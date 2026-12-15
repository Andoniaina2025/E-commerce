$(function () {
    var zoneTotal = $('.total');

    if (zoneTotal.length == 0) {
        return;
    }

    var prix = parseFloat(zoneTotal.data('prix'));

    function majTotal() {
        var quantite = parseInt($('.qty').val()) || 1;
        $('#total').text((prix * quantite).toFixed(2));
    }

    $('.qty').on('change input', majTotal);
});
