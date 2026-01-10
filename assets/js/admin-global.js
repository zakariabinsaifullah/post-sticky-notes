jQuery(document).ready(function($) {
    $(document).on('click', '.psmn-see-notes-btn', function(e) {
        e.preventDefault();
        var postId = $(this).data('post-id');
        var $btn = $(this);
        
        $btn.addClass('updating-message'); // Default WP spinner style often handled by this class or just add disabled

        $.ajax({
            url: psmnGlobal.ajaxUrl,
            type: 'POST',
            data: {
                action: 'psmn_get_notes_preview',
                post_id: postId,
                nonce: psmnGlobal.nonce
            },
            success: function(response) {
                $btn.removeClass('updating-message');
                if (response.success) {
                    openPsmnModal(response.data.html);
                } else {
                    alert('Error loading notes');
                }
            },
            error: function() {
                $btn.removeClass('updating-message');
                alert('Connection error');
            }
        });
    });

    function openPsmnModal(content) {
        var modalHtml = `
            <div class="psmn-modal-overlay">
                <div class="psmn-modal">
                    <div class="psmn-modal-header">
                        <h2>Tasks & Notes</h2>
                        <button class="psmn-modal-close"><span class="dashicons dashicons-no-alt"></span></button>
                    </div>
                    <div class="psmn-modal-body">
                        ${content}
                    </div>
                </div>
            </div>
        `;

        $('body').append(modalHtml);
        $('body').css('overflow', 'hidden');
    }

    $(document).on('click', '.psmn-modal-close, .psmn-modal-overlay', function(e) {
        if (e.target === this || $(this).hasClass('psmn-modal-close') || $(this).parent().hasClass('psmn-modal-close')) {
            $('.psmn-modal-overlay').remove();
            $('body').css('overflow', '');
        }
    });
});
