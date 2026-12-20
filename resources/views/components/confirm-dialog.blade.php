<div id="confirm-dialog" x-data x-cloak x-show="$store.confirm.open" class="ss-modal" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" data-default-label="{{ __('Hapus') }}" @keydown.escape.window="$store.confirm.close()">
    <div class="ss-modal__backdrop" @click="$store.confirm.close()"></div>
    <div class="ss-modal__panel" x-show="$store.confirm.open" x-transition>
        <span class="ss-micro">{{ __('KONFIRMASI') }}</span>
        <h3 id="confirm-title" x-text="$store.confirm.message"></h3>
        <p class="ss-form-help">{{ __('Tindakan ini tidak bisa dibatalkan.') }}</p>
        <div class="ss-modal__actions">
            <button type="button" id="confirm-cancel" class="ss-button ss-button--secondary ss-button--md" @click="$store.confirm.close()">{{ __('Batal') }}</button>
            <button type="button" class="ss-button ss-button--danger ss-button--md" @click="$store.confirm.accept()" x-text="$store.confirm.label"></button>
        </div>
    </div>
</div>
