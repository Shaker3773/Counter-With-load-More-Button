jQuery(function($){
    if (!WCLM.logged) return;

    let page = 2;
    const perPage = WCLM.perPage;

    const counter = $('#wc-counter');
    let shown = parseInt(counter.data('shown'), 10);
    const total = parseInt(counter.data('total'), 10);

    $('#wc-load-more-btn').on('click', function(){
        $.post(WCLM.ajaxurl, {
            action: 'wc_load_more',
            page: page
        }, function(res){
            res = $.trim(res);
            if (!res) {
                $('#wc-load-more-btn').remove();
                return;
            }

            $('.products').append(res);

            // count how many products actually loaded
            const loadedCount = $(res).filter('.product').length;
            shown += loadedCount;
            if (shown > total) shown = total;

            counter.find('.shown').text(shown);

            if (shown >= total) {
                $('#wc-load-more-btn').remove();
            }

            page++;
        });
    });
});
