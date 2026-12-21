<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class WorkerController extends Controller
{
    public function index(Request $request)
    {
        $lines = max(50, min(1000, (int) $request->get('lines', 200)));
        $logPath = $this->logPath();
        $logExists = is_file($logPath);
        $logContent = $logExists ? $this->tailFile($logPath, $lines) : '';
        $status = $this->runSupervisorCommand('status');

        return view('admin.worker', [
            'page_title' => 'Queue Worker',
            'log_path' => $logPath,
            'log_exists' => $logExists,
            'log_content' => $logContent,
            'lines' => $lines,
            'worker_process' => $this->workerProcess(),
            'status_output' => $status['output'],
            'status_ok' => $status['ok'],
        ]);
    }

    public function restart(Request $request)
    {
        $request->validate([
            '_token' => 'required',
        ]);

        $result = $this->runSupervisorCommand('restart');

        Log::info('Queue worker restart requested', [
            'user_id' => auth()->id(),
            'process' => $this->workerProcess(),
            'ok' => $result['ok'],
            'output' => $result['output'],
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => $result['ok'],
                'message' => $result['ok']
                    ? 'Worker restarted successfully.'
                    : 'Failed to restart worker. Check server sudo/supervisor permissions.',
                'output' => $result['output'],
            ], $result['ok'] ? 200 : 500);
        }

        return redirect()
            ->route('admin.worker.index')
            ->with($result['ok'] ? 'success' : 'error', $result['ok']
                ? 'Worker restarted successfully.'
                : ('Failed to restart worker: ' . $result['output']));
    }

    private function logPath(): string
    {
        return (string) config('queue.worker_log', storage_path('logs/worker.log'));
    }

    private function workerProcess(): string
    {
        return (string) config('queue.worker_process', 'laravel-worker:laravel-worker_00');
    }

    private function runSupervisorCommand(string $action): array
    {
        $allowed = ['status', 'restart'];
        if (! in_array($action, $allowed, true)) {
            return ['ok' => false, 'output' => 'Invalid supervisor action.'];
        }

        $processName = $this->workerProcess();
        // Only allow safe process name characters.
        if (! preg_match('/^[A-Za-z0-9_.:-]+$/', $processName)) {
            return ['ok' => false, 'output' => 'Invalid worker process name in config.'];
        }

        $command = [
            'sudo',
            '-n',
            'supervisorctl',
            $action,
            $processName,
        ];

        try {
            $process = new Process($command);
            $process->setTimeout(30);
            $process->run();

            $output = trim($process->getOutput() . "\n" . $process->getErrorOutput());

            return [
                'ok' => $process->isSuccessful(),
                'output' => $output !== '' ? $output : ($process->isSuccessful() ? 'OK' : 'No output from supervisorctl.'),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'output' => $e->getMessage(),
            ];
        }
    }

    private function tailFile(string $path, int $lines): string
    {
        try {
            $file = new \SplFileObject($path, 'r');
            $file->seek(PHP_INT_MAX);
            $lastLine = (int) $file->key();
            $start = max(0, $lastLine - $lines);

            $chunk = [];
            $file->seek($start);
            while (!$file->eof()) {
                $line = $file->current();
                if ($line !== false && $line !== '') {
                    $chunk[] = rtrim((string) $line, "\r\n");
                }
                $file->next();
            }

            return implode("\n", $chunk);
        } catch (\Throwable $e) {
            return 'Unable to read log file: ' . $e->getMessage();
        }
    }
}
