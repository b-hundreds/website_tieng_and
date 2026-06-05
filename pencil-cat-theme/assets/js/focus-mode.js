jQuery(document).ready(function($) {
    
    /* ==========================================
       Focus Mode Layout Toggle
       ========================================== */
    var isFocusMode = false;
    var mainHeader = $('.sketch-header');
    var mainFooter = $('footer');
    var container = $('#lesson-focus-container');
    var mainCol = $('#lesson-main-content');
    var sidebarCol = $('#focus-sidebar-container');

    $('#toggle-focus-mode').on('click', function(e) {
        e.preventDefault();
        isFocusMode = !isFocusMode;
        
        if (isFocusMode) {
            // Enter Focus Mode
            $('body').addClass('focus-mode-active');
            mainHeader.slideUp(200);
            mainFooter.slideUp(200);
            
            // Re-layout container into a distraction free app view
            container.css({
                'position': 'fixed',
                'top': '10px',
                'left': '10px',
                'right': '10px',
                'bottom': '10px',
                'margin': '0',
                'grid-template-columns': '1fr 300px',
                'z-index': '990',
                'height': 'calc(100vh - 20px)'
            });
            
            // Make main column scrollable individually
            mainCol.css({
                'height': '100%',
                'overflow-y': 'auto',
                'padding-right': '10px'
            });

            sidebarCol.css({
                'height': '100%',
                'overflow-y': 'auto'
            });

            $(this).html('🕶️ Exit Focus Mode').removeClass('warning').addClass('secondary');
        } else {
            // Exit Focus Mode
            $('body').removeClass('focus-mode-active');
            mainHeader.slideDown(200);
            mainFooter.slideDown(200);
            
            // Restore normal column grid
            container.css({
                'position': 'static',
                'grid-template-columns': '1fr 340px',
                'height': 'auto'
            });
            
            mainCol.css({
                'height': 'auto',
                'overflow-y': 'visible'
            });

            sidebarCol.css({
                'height': 'auto',
                'overflow-y': 'visible'
            });

            $(this).html('🕶️ Toggle Focus Mode').removeClass('secondary').addClass('warning');
        }
    });

    /* ==========================================
       AJAX Mark Lesson Complete Logic
       ========================================== */
    $('#btn-complete-lesson').on('click', function(e) {
        e.preventDefault();
        var btn = $(this);
        if (btn.hasClass('disabled')) return;

        var lessonId = btn.data('lesson-id');
        
        btn.addClass('disabled').text('Saving Progress... 🐾');

        $.ajax({
            url: pencilCatAjax.ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'mark_lesson_complete',
                nonce: pencilCatAjax.nonce,
                lesson_id: lessonId
            },
            success: function(response) {
                if (response.success) {
                    btn.text('Lesson Completed! ✅');
                    
                    // Show gamification feedback in modal
                    var modal = $('#gamification-modal');
                    
                    // Check if new badge unlocked
                    if (response.data.new_badge) {
                        $('#unlocked-badge-name').text(response.data.new_badge);
                        $('#new-badge-indicator').fadeIn();
                    } else {
                        $('#new-badge-indicator').hide();
                    }

                    // Check if certificate unlocked
                    if (response.data.cert_unlocked) {
                        $('#cert-unlocked-indicator').fadeIn();
                    } else {
                        $('#cert-unlocked-indicator').hide();
                    }

                    // Trigger modal
                    modal.addClass('open');
                    
                    // Update user metrics dynamically in page (if present)
                    $('.user-points-val').text(response.data.points);
                } else {
                    btn.removeClass('disabled').text('Complete Lesson & Earn Tuna 🐟');
                    alert('😿 Error: ' + response.data.message);
                }
            },
            error: function() {
                btn.removeClass('disabled').text('Complete Lesson & Earn Tuna 🐟');
                alert('😿 Failed to connect to core engine. Check network!');
            }
        });
    });
});
