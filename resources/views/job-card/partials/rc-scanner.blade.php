<dialog id="rcReview" aria-labelledby="rcTitle" style="border:0;border-radius:16px;width:min(600px,94vw);max-height:90vh;padding:22px;color:#1b2850">
    <div class="d-flex justify-content-between align-items-center">
        <h5 id="rcTitle">Review RC details</h5>
        <button type="button" class="btn-close" aria-label="Close scanner" data-rc="close"></button>
    </div>
    <p class="small text-muted" data-rc="notice" data-url="{{ route('job_card.rc_scan', [], false) }}" data-token="{{ csrf_token() }}">Photos are processed by Gemini, with OpenAI as backup.</p>
    <p class="small text-muted">Check each number against the RC. Only blank Job Card fields will be filled.</p>
    <video hidden playsinline muted autoplay style="width:100%;max-height:40vh"></video>
    <img hidden alt="Latest RC photo" style="width:100%;max-height:30vh;object-fit:contain">
    <input hidden type="file" accept="image/*" data-rc="file">
    <input hidden type="file" accept="image/*" capture="environment" data-rc="capture">
    <div class="d-flex flex-wrap gap-2 my-2">
        <button type="button" class="btn btn-primary btn-sm" data-rc="snap" hidden>Take photo</button>
        <button type="button" class="btn btn-outline-primary btn-sm" data-rc="camera">Camera</button>
        <button type="button" class="btn btn-outline-primary btn-sm" data-rc="upload">Add photo</button>
    </div>
    <p role="status" class="small" data-rc="status"></p>
    <div class="row g-2" data-rc="fields"></div>
    <label class="d-block my-3"><input type="checkbox" data-rc="owner"> Use RC owner as customer and fill address</label>
    <details><summary>Review recognized text</summary><pre style="white-space:pre-wrap;max-height:160px;overflow:auto"></pre></details>
    <div class="d-flex justify-content-end gap-2 mt-3">
        <button type="button" class="btn btn-light" data-rc="cancel">Cancel</button>
        <button type="button" class="btn btn-primary" data-rc="apply">Apply to Job Card</button>
    </div>
</dialog>
