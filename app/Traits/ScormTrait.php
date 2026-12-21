<?php

namespace App\Traits;

use ZipArchive;
use DOMDocument;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

trait ScormTrait
{
    /**
     * Boot the trait and automatically generate a slug before saving.
     */


    protected function filePathUrl($file, $driver = 'local')
    {
        $result['name'] = '';
        $result['link'] = '';
        $path = '';

        if (isset($file)) {
            $ext = $file->getClientOriginalExtension();
            if (!$this->isFileAllow($ext)) {
                return null;
            }
            $result['name'] = pathinfo($file, PATHINFO_FILENAME);
            $current_date = Carbon::now()->format('d-m-Y');
              $relativePath  = 'uploads/file/' . $current_date;
            $finalLocation = public_path($relativePath);

            // $finalLocation = public_path('uploads/file/' . $current_date);
            // $finalLocation = 'uploads/file/' . $current_date;
            if (!File::isDirectory($finalLocation)) {
                File::makeDirectory($finalLocation, 0777, true, true);
            }

            $file_name = md5(uniqid()) . '.' . $ext;
            $link     = $relativePath  . '/' . $file_name;
            $new_file = $finalLocation . '/' . $file_name; 
            // $link = $new_file = $finalLocation . '/' . $file_name;
            $result['size'] = 0;
            if ($driver == 'local') {
                File::move($file, $new_file);
                $result['size'] = File::size(public_path($link)) ?? 0;
            } elseif ($driver == 's3') {
                Storage::disk('s3')->put($new_file, file_get_contents($file), 'public');
                $link = Storage::disk('s3')->url($new_file);
            }

            File::deleteDirectory($path);

            $result['extension'] = $ext;
            $result['link'] = public_path($link);

            if ($ext == 'php') {
                return null;
            }

            return $result;
        } else {
            return null;
        }
    }

    protected function getScormUrl($path, $host = 'local')
    {
        $uniqId = uniqid();
        $contents = '';
        try {
            $zip = new ZipArchive;
            $res = $zip->open($path);
            $no_of_lesson = 0;

            if ($res === true) {
                $stream = $zip->getStream('imsmanifest.xml');


                /*******************for get no of lesson inside course ************************************ */
                $undJsContent = $zip->getFromName('scormcontent/locales/und.js');
                if ($undJsContent) {
                  
                    // Step 1: Extract base64 string from JS
                    if (preg_match('/"course:und",\s*"([^"]+)"/', $undJsContent, $matches)) {
                        $base64 = $matches[1];
                    } else {
                        return 'Base64 string not found in und.js.';
                    }
    
                    // Step 2: Decode base64 → binary
                    $binary = base64_decode($base64);
    
                    // Step 3: Decode JSON
                    $json = json_decode($binary, true);
                    if ($json  && isset($json['course']['lessons'])) {
                        $no_of_lesson = count($json['course']['lessons']);
                    }
                }
                /*****************end *for get no of lesson inside course ******************************** */

                if (!$stream) {
                    abort(500, 'The uploaded SCORM file is not compatible.');
                }

                while (!feof($stream)) {
                    $contents .= fread($stream, 2);
                }

                $zip->extractTo(storage_path('app/tempScorm/' . $uniqId));
                $zip->close();
            } else {
                abort(500, 'Error! Could not open uploaded SCORM File');
            }


            $src = storage_path('app/tempScorm/' . $uniqId);
            $folder = '/public/uploads/scorm/' . $uniqId . '/';
            $temp_folder = 'storage/app/tempScorm/' . $uniqId . '/';
            $dst = base_path($folder);

            $imsmanifest = base_path($temp_folder . 'imsmanifest.xml');
            $index = 'index.html';
            if (file_exists($imsmanifest)) {
                $result = simplexml_load_file($imsmanifest)[0];
                $index = $result->resources->resource['href'][0];
            }

            if ($host == "SCORM-AwsS3") {
                $files = Storage::allFiles('tempScorm/' . $uniqId . '/');
                foreach ($files as $object) {
                    $path_info = pathinfo($object);
                    $file_name = $path_info['filename'] . '.' . $path_info['extension'];
                    $dirname = str_replace('tempScorm/', '', $path_info['dirname']);
                    $fullname = $dirname . '/' . $file_name;
                    Storage::disk('s3')->put($fullname, file_get_contents(storage_path('app/' . $object), 'public'));
                }
                $link = Storage::disk('s3')->url($uniqId);
                $link .= '/' . $index;
                $return = $link;
            } else {
                $this->recurse_copy($src, $dst);
                $return = $folder . $index;
            }



            $manifestData = $this->parseLMSManifest($contents);

            if ($manifestData['version'] != 'scorm_2004') {
                throw new \Exception('This system only supports SCORM 2004 packages. You uploaded: ' . $manifestData['version']);
            }
            $manifestData['url'] = $return;
            $manifestData['no_of_lesson'] = $no_of_lesson;
            $this->deleteFile($host, $path);
            return $manifestData;
        } catch (\Exception $e) {
            $this->deleteFile($host, $path);
            throw $e;
        }
        return false;
    }

    private function parseLMSManifest($contents)
    {

        $data = [];
        $dom = new DOMDocument();
        $dom->loadXML($contents);
        $manifest = $dom->getElementsByTagName('manifest')->item(0);
        if (!is_null($manifest->attributes->getNamedItem('identifier'))) {
            $data['identifier'] = $manifest->attributes->getNamedItem('identifier')->nodeValue;
        } else {
            $data['identifier'] = '';
        }

        $titles = $dom->getElementsByTagName('title');
        if ($titles->length > 0) {
            $data['title'] = trim($titles->item(0)->textContent);
        }

        $scormVersionElements = $dom->getElementsByTagName('schemaversion');


        $SCORM_12 = 'scorm_12';
        $SCORM_2004 = 'scorm_2004';
        if ($scormVersionElements->length > 0) {
            switch ($scormVersionElements->item(0)->textContent) {
                case '1.2':
                    $data['version'] = $SCORM_12;
                    break;
                case 'CAM 1.3':
                case '2004 3rd Edition':
                case '2004 4th Edition':
                    $data['version'] = $SCORM_2004;
                    break;
                default:
                    $data['version'] = $SCORM_12;
            }
        } else {
            $data['version'] = $SCORM_12;
        }

        return $data;
    }

    public function isFileAllow($ext)
    {
        $notAllow = ['exe', 'php', 'js', 'sh', 'bin'];
        if (in_array($ext, $notAllow)) {
            return false;
        } else {
            return true;
        }
    }


    public function deleteFile($host, $path = null)
    {
        if (storage_path('app/tempScorm')) {
            $this->delete_directory(storage_path('app/tempScorm'));
        }
        if ($path) {
            File::delete($path);
        }
    }

    function delete_directory($dirname)
    {
        try {
            if (is_dir($dirname)) {
                $dir_handle = opendir($dirname);
                if (!$dir_handle)
                    return false;
                while ($file = readdir($dir_handle)) {
                    if ($file != "." && $file != "..") {
                        if (!is_dir($dirname . "/" . $file))
                            unlink($dirname . "/" . $file);
                        else
                            $this->delete_directory($dirname . '/' . $file);
                    }
                }
                closedir($dir_handle);
                rmdir($dirname);
                return true;
            } else {
                return false;
            }
        } catch (\Exception $e) {
            return false;
        }
    }
    function recurse_copy($src, $dst)
    {
        try {
            $dir = opendir($src);
            if (!is_dir($dst)) {
                mkdir($dst, 0777, true);
            }
            while (false !== ($file = readdir($dir))) {
                if (($file != '.') && ($file != '..')) {
                    if (is_dir($src . '/' . $file)) {
                        $this->recurse_copy($src . '/' . $file, $dst . '/' . $file);
                    } else {
                        copy($src . '/' . $file, $dst . '/' . $file);
                    }
                }
            }
            closedir($dir);
        } catch (\Exception $e) {
            dd($e);
            // GettingError($e->getMessage(), url()->current(), request()->ip(), request()->userAgent());
        }
    }


    public function deleteScormFolder($scormPath)
    {
        // Example input: "/public/uploads/scorm/6818b746d8311/scormdriver/"
        // Remove any trailing slash
        $scormPath = rtrim($scormPath, '/');

        // Split the path into segments
        $segments = explode('/', $scormPath);

        // Find the folder name (assumed to be the segment after "scorm")
        $scormIndex = array_search('scorm', $segments);
        if ($scormIndex !== false && isset($segments[$scormIndex + 1])) {
            $folderName = $segments[$scormIndex + 1];

            // Build full path to delete
            $folderToDelete = public_path("uploads/scorm/$folderName");

            // Check if folder exists and delete it
            if (File::exists($folderToDelete)) {
                File::deleteDirectory($folderToDelete);
                return true;
            } else {
                return false;
            }
        }

       
    }
      public function deleteScormFile($scormFilePath)
    {
        // Example input: "/storage/courses/SCORM_file/oQftu77ugsrd5827qukdyodffDGhfjlo.zip"
        // Remove zip file if exists
        $scormFilePath = 'storage/'.$scormFilePath;
        if (File::exists($scormFilePath)) {
            File::delete($scormFilePath);
        }
       
    }
}
