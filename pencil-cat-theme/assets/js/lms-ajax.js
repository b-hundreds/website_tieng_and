jQuery(document).ready(function($) {
    if ($('#lms-filter-form').length === 0) return;

    var filterForm = $('#lms-filter-form');
    var courseList = $('#course-list-container');
    var countDisplay = $('#course-count-display');
    var loader = $('#lms-loader');
    var debounceTimer;

    // Trigger filter on checkbox changes
    filterForm.on('change', 'input[type="checkbox"]', function() {
        filterCourses();
    });

    // Trigger filter on text input with a debounce of 300ms
    $('#lms-search-input').on('keyup input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            filterCourses();
        }, 400);
    });

    function filterCourses() {
        // Prepare search and checkbox values
        var searchVal = $('#lms-search-input').val();
        
        var categories = [];
        $('input[name="categories[]"]:checked').each(function() {
            categories.push($(this).val());
        });

        var levels = [];
        $('input[name="levels[]"]:checked').each(function() {
            levels.push($(this).val());
        });

        var difficulties = [];
        $('input[name="difficulties[]"]:checked').each(function() {
            difficulties.push($(this).val());
        });

        var tiers = [];
        $('input[name="tiers[]"]:checked').each(function() {
            tiers.push($(this).val());
        });

        // Show cute yarn loader, fade out grid
        courseList.css('opacity', '0.4');
        loader.show();

        // Perform AJAX request
        $.ajax({
            url: pencilCatAjax.ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'filter_courses',
                nonce: pencilCatAjax.nonce,
                search: searchVal,
                categories: categories,
                levels: levels,
                difficulties: difficulties,
                tiers: tiers
            },
            success: function(response) {
                loader.hide();
                courseList.css('opacity', '1');

                if (response.success) {
                    // Update courses grid with smooth pencil-scratch fade-in
                    courseList.html(response.data.html);
                    countDisplay.text('Courses found: ' + response.data.count);
                } else {
                    courseList.html('<div style="grid-column: 1 / -1; text-align: center; padding: 40px; font-family: var(--font-hand); font-size: 1.5rem;">😿 Something went wrong with the yarn. Try reloading!</div>');
                }
            },
            error: function() {
                loader.hide();
                courseList.css('opacity', '1');
                courseList.html('<div style="grid-column: 1 / -1; text-align: center; padding: 40px; font-family: var(--font-hand); font-size: 1.5rem;">😿 Server connection lost. Cats ran away!</div>');
            }
        });
    }
});
