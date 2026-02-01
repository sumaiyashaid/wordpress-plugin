jQuery(document).ready(function ($) {

    $('#load-products').on('click', function () {

        // Show loading
        $('#product-result').html('Loading products...');

        // Ajax Call
        $.ajax({

            url: hwp_ajax.ajax_url,
            type: 'POST',

            data: {
                action: 'load_products'
            },

            success: function (response) {

                $('#product-result').html(response);

            },

            error: function () {

                $('#product-result').html('Something went wrong');

            }

        });

    });

});
