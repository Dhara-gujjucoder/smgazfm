@extends('layouts.main')

@section('title')
    {{ $page_title }}
@endsection

@section('content')
    <div class="setting-wrapper">
        <div class="setting-box-width" style="max-width: 1100px;">
            <div class="setting-middle-sec setting-account-sec">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h5 class="mb-1">Queue Worker</h5>
                        <div class="text-muted small">
                            Process: <code>{{ $worker_process }}</code>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.worker.index', ['lines' => $lines]) }}"
                            class="btn table-sm-btn big-btn blackbg">Refresh Logs</a>
                        <form id="restartWorkerForm" method="POST" action="{{ route('admin.worker.restart') }}"
                            class="d-inline">
                            @csrf
                            <button type="submit" class="btn table-sm-btn big-btn redbg" id="restartWorkerBtn">
                                Restart Worker
                            </button>
                        </form>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-semibold mb-1">Supervisor Status</label>
                    <pre class="p-3 mb-0"
                        style="background:#111827;color:#d1fae5;border-radius:8px;max-height:120px;overflow:auto;font-size:12px;">{{ $status_output ?: 'No status output.' }}</pre>
                    @unless ($status_ok)
                        <div class="note-box mt-2 mb-0">
                            <strong>Note:</strong> Status failed. On the server, allow passwordless sudo for
                            <code>www-data</code> to run
                            <code>supervisorctl status/restart {{ $worker_process }}</code>.
                        </div>
                    @endunless
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div>
                        <label class="form-label fw-semibold mb-0">Recent Worker Log</label>
                        <div class="text-muted small"><code>{{ $log_path }}</code></div>
                    </div>
                    <form method="GET" action="{{ route('admin.worker.index') }}" class="d-flex align-items-center gap-2">
                        <label class="small mb-0">Lines</label>
                        <select name="lines" class="form-select form-select-sm" style="width:auto;"
                            onchange="this.form.submit()">
                            @foreach ([100, 200, 300, 500, 1000] as $option)
                                <option value="{{ $option }}" @selected($lines == $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @if (!$log_exists)
                    <div class="alert alert-warning mb-0">Log file not found yet. It will appear after the worker writes
                        output.</div>
                @else
                    <pre id="workerLogBox" class="p-3 mb-0"
                        style="background:#0b1220;color:#e5e7eb;border-radius:8px;max-height:520px;overflow:auto;font-size:12px;white-space:pre-wrap;">{{ $log_content }}</pre>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        (function() {
            var box = document.getElementById('workerLogBox');
            if (box) {
                box.scrollTop = box.scrollHeight;
            }

            $('#restartWorkerForm').on('submit', function(e) {
                e.preventDefault();
                var $btn = $('#restartWorkerBtn');
                $btn.prop('disabled', true).text('Restarting...');

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {
                        if (typeof show_success === 'function') {
                            show_success(res.message || 'Worker restarted successfully.');
                        } else {
                            alert(res.message || 'Worker restarted successfully.');
                        }
                        setTimeout(function() {
                            window.location.reload();
                        }, 800);
                    },
                    error: function(xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message)
                            ? xhr.responseJSON.message
                            : 'Failed to restart worker.';
                        if (typeof show_error === 'function') {
                            show_error(msg);
                        } else {
                            alert(msg);
                        }
                        $btn.prop('disabled', false).text('Restart Worker');
                    }
                });
            });
        })();
    </script>
@endsection
