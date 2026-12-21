@if (session('created_schedule_urls'))
    <script>
        (function() {
            const urls = @json(session('created_schedule_urls'));
            const successMsg = @json(session('success', 'Class schedule created successfully.'));
            const popupTitle = @json(session('schedule_urls_popup_title', count(session('created_schedule_urls', [])) > 1 ? 'Schedules Created' : 'Schedule Created'));

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            let listHtml = '';
            urls.forEach(function(item, index) {
                const title = escapeHtml(item.title || ('Schedule ' + (index + 1)));
                const dateLabel = item.scheduled_on ? escapeHtml(item.scheduled_on) : '';
                const url = escapeHtml(item.url || '');
                const dayBadge = urls.length > 1
                    ? `<span class="csu-day-badge">Day ${index + 1} of ${urls.length}</span>`
                    : '';

                listHtml += `
                    <div class="csu-card">
                        <div class="csu-card-top">
                            <div class="csu-card-title">${title}</div>
                            ${dayBadge}
                        </div>
                        ${dateLabel ? `<div class="csu-card-date"><i class="ti ti-calendar"></i> ${dateLabel}</div>` : ''}
                        <div class="csu-url-row">
                            <a href="${url}" target="_blank" rel="noopener" class="csu-url-link" title="${url}">
                                <i class="ti ti-link"></i>
                                <span>${url}</span>
                            </a>
                            <button type="button" class="csu-copy-btn copy-created-schedule-url" data-url="${url}" title="Copy URL">
                                <i class="ti ti-copy"></i>
                                <span>Copy</span>
                            </button>
                        </div>
                    </div>
                `;
            });

            const html = `
                <div class="csu-wrap">
                    <p class="csu-success-msg">${escapeHtml(successMsg)}</p>
                    <div class="csu-section-label">
                        <i class="ti ti-world"></i>
                        Public URL${urls.length > 1 ? 's' : ''}
                        <span class="csu-count">${urls.length}</span>
                    </div>
                    <div class="csu-list">
                        ${listHtml}
                    </div>
                </div>
            `;

            Swal.fire({
                icon: 'success',
                title: popupTitle,
                html: html,
                confirmButtonText: 'Done',
                showCancelButton: false,
                allowOutsideClick: false,
                width: 720,
                customClass: {
                    popup: 'my-custom-popup cust-pop-mess learner-flash-popup created-schedule-urls-popup',
                    title: 'my-custom-title',
                    confirmButton: 'btn btn-primary table-sm-btn big-btn greenbg',
                    icon: 'my-custom-icon swal2-success'
                },
                didOpen: function() {
                    const popup = Swal.getPopup();
                    if (!popup) return;

                    popup.querySelectorAll('.copy-created-schedule-url').forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            const rawUrl = this.getAttribute('data-url') || '';

                            const onCopied = () => {
                                this.classList.add('is-copied');
                                const label = this.querySelector('span');
                                const icon = this.querySelector('i');
                                const prevLabel = label ? label.textContent : '';
                                const prevIcon = icon ? icon.className : '';
                                if (label) label.textContent = 'Copied';
                                if (icon) icon.className = 'ti ti-check';
                                setTimeout(() => {
                                    this.classList.remove('is-copied');
                                    if (label) label.textContent = prevLabel || 'Copy';
                                    if (icon) icon.className = prevIcon || 'ti ti-copy';
                                }, 1400);
                            };

                            if (navigator.clipboard && navigator.clipboard.writeText) {
                                navigator.clipboard.writeText(rawUrl).then(onCopied).catch(function() {
                                    const temp = document.createElement('textarea');
                                    temp.value = rawUrl;
                                    document.body.appendChild(temp);
                                    temp.select();
                                    document.execCommand('copy');
                                    document.body.removeChild(temp);
                                    onCopied();
                                });
                            } else {
                                const temp = document.createElement('textarea');
                                temp.value = rawUrl;
                                document.body.appendChild(temp);
                                temp.select();
                                document.execCommand('copy');
                                document.body.removeChild(temp);
                                onCopied();
                            }
                        });
                    });
                }
            });
        })();
    </script>
@elseif (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: {!! json_encode(session('success')) !!},
            confirmButtonText: 'OK',
            showCancelButton: false,
            customClass: {
                popup: 'my-custom-popup cust-pop-mess learner-flash-popup',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn greenbg',
                icon: 'my-custom-icon swal2-success'
            }
        });
    </script>
@endif
@if (session('error'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Error',
            text: {!! json_encode(session('error')) !!},
            confirmButtonText: 'OK',
            showCancelButton: false,
            customClass: {
                popup: 'my-custom-popup cust-pop-mess learner-flash-popup',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                icon: 'my-custom-icon swal2-warning'
            }
        });
    </script>
@endif
@include('layouts.partials.styled-flash-helpers')
