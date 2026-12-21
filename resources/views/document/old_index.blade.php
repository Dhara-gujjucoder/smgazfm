@extends('layouts.document')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="materal-middle-wrapper">
    <div class="mat-tab-sec">
        <ul>
            <li><a href="" class="active"><i class="ti ti-stack-2"></i> All Documents</a></li>
            <li><a href=""><i class="ti ti-upload"></i> My Uploads</a></li>
            <li><a href=""><i class="ti ti-share"></i> Admin Shared</a></li>
        </ul>
    </div>

    <div>


        <div class="drop-zone drag-drop-browser" id="drop-zone">
            <div class="drag-cont-text">
                <h4>Drag & Drop Files Here</h4>
                <p>or click to browse</p>
            </div>
            <button class="bntsize table-sm-btn browser-upload-btn redbg" id="choose-files-btn">Choose Files</button>
            <div class="browser-formet">Supported formats: POF, DOC, Docx, PPT, PPT'" XCS, XCSX, JPG, PNG</div>
            <input type="file" id="file-input" multiple hidden>
        </div>



        <div class="uploadfilepreview" id="preview"></div>

    </div>
</div>


@endsection
@section('script')
<script>
    const dropZone = document.getElementById("drop-zone");
    const fileInput = document.getElementById("file-input");
    const chooseFilesBtn = document.getElementById("choose-files-btn");
    const previewContainer = document.getElementById("preview");

    // Open file dialog
    chooseFilesBtn.addEventListener("click", () => fileInput.click());
    dropZone.addEventListener("click", () => fileInput.click());

    // Handle file input change
    fileInput.addEventListener("change", () => {
        if (fileInput.files.length) {
            handleFiles(fileInput.files);
        }
    });

    // Drag-and-drop behavior
    dropZone.addEventListener("dragover", (e) => {
        e.preventDefault();
        dropZone.classList.add("hover");
    });

    dropZone.addEventListener("dragleave", () => {
        dropZone.classList.remove("hover");
    });

    dropZone.addEventListener("drop", (e) => {
        e.preventDefault();
        dropZone.classList.remove("hover");
        const files = e.dataTransfer.files;
        if (files.length) {
            handleFiles(files);
        }
    });

    // Handle and preview all files
    function handleFiles(files) {
        Array.from(files).forEach(file => {
            const fileItem = document.createElement("div");
            fileItem.className = "file-item";

            // If it's an image, show preview
            if (file.type.startsWith("image/")) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    fileItem.appendChild(img);
                    addFileName(fileItem, file.name);
                    previewContainer.appendChild(fileItem);
                };
                reader.readAsDataURL(file);
            } else {
                // Show icon for other types
                const icon = document.createElement("div");
                icon.className = "file-icon";
                icon.innerHTML = getFileIcon(file.name);
                fileItem.appendChild(icon);
                addFileName(fileItem, file.name);
                previewContainer.appendChild(fileItem);
            }
        });
    }

    // Add file name element
    function addFileName(container, name) {
        const fileName = document.createElement("div");
        fileName.className = "file-name";
        fileName.textContent = name;
        container.appendChild(fileName);
    }

    // Return emoji icon based on file type
    function getFileIcon(filename) {
        const ext = filename.split('.').pop().toLowerCase();
        const icons = {
            pdf: "📄",
            doc: "📄",
            docx: "📄",
            xls: "📊",
            xlsx: "📊",
            txt: "📃",
            zip: "🗜️",
            rar: "🗜️",
            csv: "📑",
            ppt: "📽️",
            pptx: "📽️",
            json: "🧾",
            html: "🌐",
            js: "📟",
            default: "📁"
        };
        return icons[ext] || icons.default;
    }
</script>
@endsection
