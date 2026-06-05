jQuery(document).ready(function($) {
    // Animate sketchy graph bars on load
    if ($('.sketch-graph').length > 0) {
        setTimeout(function() {
            $('.sketch-graph-bar').each(function() {
                var bar = $(this);
                // Trigger height transition by applying active heights based on raw data percentages
                var originalStyle = bar.attr('style') || '';
                
                // Read height percent from styles or calculate
                if (originalStyle.indexOf('height:') !== -1) {
                    var heightMatch = originalStyle.match(/height:\s*(\d+)%/);
                    if (heightMatch && heightMatch[1]) {
                        var targetHeight = heightMatch[1] + '%';
                        bar.css('height', '0%');
                        setTimeout(function() {
                            bar.css('height', targetHeight);
                        }, 100);
                    }
                }
            });
        }, 300);
    }

    // Handle Mock booking triggers for VIP Coaching calendar
    $('.sketch-card').on('click', '.sketch-btn.success', function(e) {
        var btn = $(this);
        // Ensure this is inside booking calendar
        if (btn.closest('.sketch-card').find('h3').text().indexOf('Coaching Calendar') !== -1) {
            e.preventDefault();
            if (btn.hasClass('disabled')) return;
            
            btn.addClass('disabled').text('Booked! ✅').css('background-color', 'var(--mint-pencil)');
            alert('🐾 Appointment scheduled successfully! Check your email for the Zoom link.');
        }
    });
});
