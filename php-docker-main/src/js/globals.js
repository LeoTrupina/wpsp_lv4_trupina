jQuery.extend({
    GetHTML: function (url) {
        var sHTML = "";

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'html',
            async: false,
            success: function (oData) {
                sHTML = oData;
            }
        });

        return sHTML;
    }
});

function GetModal(sHref) {

    var sModalId = "modals";

    $('#' + sModalId).removeData('bs.modal');

    var sData = $.GetHTML(sHref);

    $('#' + sModalId + ' .modal-content').html(sData);

    $('#' + sModalId).modal({
        show: true,
        backdrop: 'static',
        keyboard: false
    });
}