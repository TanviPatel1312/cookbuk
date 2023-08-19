"use strict";
var DatatablesDataSource = function() {

    var sourceDataTable = function() {

  

        var table = $('#payment_table');
       
        // begin first table
          table = $('#payment_table').DataTable({
            "processing": true,
            "serverSide": true,
            "stateSave": true,
            "lengthMenu": [10, 25, 50],
            "responsive": true,
            // "iDisplayLength": 2,
            "ajax": {
                "url": $('#payment_table').attr('data-url'),
                "dataType": "json",
                "type": "POST",
                "data":{
                    date_from:$('#date_from').val(),
                    date_to:$('#date_to').val(),

                }
            },
            "order": [
                [0, "desc"]
            ],
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "payment_id"
                },
                {
                    "data": "created_at"
                },
                {
                    "data": "name"
                },
                {
                    "data": "payment_mode"
                },
                {
                    "data": "amount"
                },
                {
                    "data": "status"
                },

                // {
                //     "data": "action"
                // }
            ]
        });
      
        

    };

    return {

        //main function to initiate the module
        init: function() {
            sourceDataTable();
            
        },

    };

}();

jQuery(document).ready(function() {

    $(".dateFrom").datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
    }).on('changeDate', function (selected) {
        var startDate = new Date(selected.date.valueOf());
        $('.dateTo').datepicker('setStartDate', startDate);
    }).on('clearDate', function (selected) {
        $('.dateTo').datepicker('setStartDate', null);
    });

    $(".dateTo").datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
    }).on('changeDate', function (selected) {
        var endDate = new Date(selected.date.valueOf());
        $('.dateFrom').datepicker('setEndDate', endDate);
    }).on('clearDate', function (selected) {
        $('.dateFrom').datepicker('setEndDate', null);
    });



    $("#btn_clear").click(function(){

        $('#date_from').val('');
        $('#date_to').val('');
    
        $('#payment_table').DataTable().destroy();
        DatatablesDataSource.init();
    
    });


    $("#search").click(function(){
        $('#payment_table').DataTable().destroy();
        DatatablesDataSource.init();
    });

    DatatablesDataSource.init();
});