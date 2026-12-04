    <link rel="stylesheet" href="{{ asset('css/modal.css') }}">
@if(session('success'))
<div id="successModalOverlay" class="success-modal-overlay">
    <div class="success-modal-box">
        <button type="button" class="success-modal-close" id="closeSuccessModalBtn">&times;</button>
        <div class="success-modal-icon">✓</div>
        <h3 class="success-modal-title">Успешно!</h3>
        <p class="success-modal-text">{{ session('success') }}</p>
        <button type="button" class="success-modal-btn" id="okSuccessModalBtn">Понятно</button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const overlay = document.getElementById('successModalOverlay');
        if (!overlay) return;

        const redirectUrl = @json(session('redirect_to'));

        const closeModal = () => {
            if (redirectUrl) {
                window.location.href = redirectUrl;
                return;
            }
            overlay.style.opacity = '0';
            setTimeout(() => overlay.remove(), 200);
        };

        document.getElementById('closeSuccessModalBtn')?.addEventListener('click', closeModal);
        document.getElementById('okSuccessModalBtn')?.addEventListener('click', closeModal);

        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeModal();
        });

        setTimeout(closeModal, 2500);
    });
</script>
@endif
