<div class="modal fade manage-schedule-popup" id="asarcoSignatureExampleModal" tabindex="-1" aria-hidden="true"
    data-bs-backdrop="true" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="asarcoSignatureExampleTitle">Example</h5>
                        <span>Asarco certificate signature placement</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body asarco-example-modal-body">
                <img id="asarcoSignatureExampleImage" src="" alt="Asarco certificate example">
            </div>
        </div>
    </div>
</div>
