$(document).ready(function() {
    $(document).on('click','.close',function(){
        $('#meeting_link').modal('hide');
    })
    //AJAX LOGIN
    // $(document).on('click','.btn-login',function(e){
    //     e.preventDefault();
    //     var form = $('#admin_login_form')[0]; // You need to use standard javascript object here
    //     var formData = new FormData(form);
    //     if($('#admin_login_form').valid()){
    //         var that = $(this);
    //         var button = that;
    //         var currentButtonHTML = button.html();
    //         button.empty();
    //         button.append(processingLoader);
    //         that.prop('disabled', true);
    //         $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    //         $.ajax({
    //             dataType: 'json',
    //             cache: false,
    //             contentType: false,
    //             processData: false,
    //             data: formData,
    //             type: 'post',
    //             url: siteUrl + '/login',
    //             success: function(obj) 
    //             {
    //                 if (obj.code == 1) 
    //                 {
    //                     if(obj.attempt == 2){
    //                         var x = "You're logged in from another device, are you sure you wish to continue ?";
    //                         $('<div>' + x + '</div>').dialog({
    //                             resizable: false,
    //                             title:'Heads up !!!',
    //                             buttons: {
    //                                 "Go Ahead": function() {
    //                                     form.submit();
    //                                     window.location.href = "/admin/meetings";
    //                                     button.empty();
    //                                     button.append(currentButtonHTML);
    //                                     that.prop('disabled', false);
    //                                 },
    //                                 'Logout': function() {
    //                                     $(this).dialog("close"); //close confirmation
    //                                     button.empty();
    //                                         button.append(currentButtonHTML);
    //                                         that.prop('disabled', false);
                                            
    //                                         $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    //                                         $.ajax({
    //                                             dataType: 'json',
    //                                             cache: false,
    //                                             contentType: false,
    //                                             processData: false,
    //                                             data: formData,
    //                                             type: 'post',
    //                                             url: siteUrl + '/logout',
    //                                             success: function(obj) 
    //                                             {
    //                                                 if (obj.code == 1) 
    //                                                 {
    //                                                     window.location.href = "/admin/login";     
    //                                                 }
    //                                                 else {
    //                                                     errormsg(obj.message, 5000);
    //                                                 }
    //                                             },
    //                                             error: function(obj) {
    //                                                 errormsg(csrf_error);
    //                                             },
    //                                         });
    //                                 }
    //                             }
    //                         }).prev(".ui-dialog-titlebar").css("color","red");
    //                     }
    //                     else if(obj.attempt == 3){
    //                         var x = "You're logged in from 3rd Device. Your account will be locked if you login from one more device.";
    //                         $('<div>' + x + '</div>').dialog({
    //                             resizable: false,
    //                             title:'Heads up !!!',
    //                             buttons: {
    //                                 "Go Ahead": function() {
    //                                     form.submit();
    //                                     window.location.href = "/admin/meetings";
    //                                     button.empty();
    //                                     button.append(currentButtonHTML);
    //                                     that.prop('disabled', false);
    //                                 },
    //                                 'Logout': function() {
    //                                     $(this).dialog("close"); //close confirmation
    //                                     button.empty();
    //                                         button.append(currentButtonHTML);
    //                                         that.prop('disabled', false);
                                            
    //                                         $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    //                                         $.ajax({
    //                                             dataType: 'json',
    //                                             cache: false,
    //                                             contentType: false,
    //                                             processData: false,
    //                                             data: formData,
    //                                             type: 'post',
    //                                             url: siteUrl + '/logout',
    //                                             success: function(obj) 
    //                                             {
    //                                                 if (obj.code == 1) 
    //                                                 {
    //                                                     window.location.href = "/admin/login";     
    //                                                 }
    //                                                 else {
    //                                                     errormsg(obj.message, 5000);
    //                                                 }
    //                                             },
    //                                             error: function(obj) {
    //                                                 errormsg(csrf_error);
    //                                             },
    //                                         });
    //                                 }
    //                             }
    //                         }).prev(".ui-dialog-titlebar").css("color","red");   
    //                     }
    //                     else if(obj.attempt == 4){
    //                         var x = "Your account has been locked because of login from Multiple Locations. Kindly contact Administrator to unlock your account.";
    //                         $('<div>' + x + '</div>').dialog({
    //                             resizable: false,
    //                             title:'Heads up !!!',
    //                             buttons: {
    //                                 "OK": function() {
    //                                     $(this).dialog("close"); //close confirmation
    //                                     button.empty();
    //                                     button.append(currentButtonHTML);
    //                                     that.prop('disabled', false);
                                        
    //                                     $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    //                                     $.ajax({
    //                                         dataType: 'json',
    //                                         cache: false,
    //                                         contentType: false,
    //                                         processData: false,
    //                                         data: formData,
    //                                         type: 'post',
    //                                         url: siteUrl + '/logout',
    //                                         success: function(obj) 
    //                                         {
    //                                             if (obj.code == 1) 
    //                                             {
    //                                                 window.location.href = "/admin/login";     
    //                                             }
    //                                             else {
    //                                                 errormsg(obj.message, 5000);
    //                                             }
    //                                         },
    //                                         error: function(obj) {
    //                                             errormsg(csrf_error);
    //                                         },
    //                                     });
    //                                 },
                                    
    //                             }
    //                         }).prev(".ui-dialog-titlebar").css("color","red");
                            
    //                     }
    //                     else{
    //                         form.submit();
    //                         window.location.href = "/admin/meetings";
    //                     }
                                    
    //                 }
    //                 else {
    //                     button.empty();
    //                     button.append(currentButtonHTML);
    //                     that.prop('disabled', false);
    //                     $(document).find('.js-notification-login').text('');
    //                     $(document).find('.js-notification-login').append('<div class="alert alert-danger">' + obj.msg + '</div>');
    //                 }
    //             },
    //             error: function(obj) {
    //                 errormsg(csrf_error);
    //             },
    //         });
    //     }
    // })
    // //
    // //AJAX LOGOUT
    // $(document).on('click','.btn-logout',function(){
    //     var form = $('#admin_login_form')[0]; // You need to use standard javascript object here
    //     var formData = new FormData(form);
    //     $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    //     $.ajax({
    //         dataType: 'json',
    //         cache: false,
    //         contentType: false,
    //         processData: false,
    //         data: formData,
    //         type: 'post',
    //         url: siteUrl + '/logout',
    //         success: function(obj) 
    //         {
    //             if (obj.code == 1) 
    //             {
    //                 window.location.href = "/admin/login";     
    //             }
    //             else {
    //                 errormsg(obj.message, 5000);
    //             }
    //         },
    //         error: function(obj) {
    //             errormsg(csrf_error);
    //         },
    //     });
    // })
   
    // $( "#frm_notice" ).submit(function( event ) {
    //     //event.preventDefault();
    //     if($(document).find('#file').val() == ''){
    //         $(document).find('.notice-attachement').addClass('has-error');
    //         $(document).find('.notice-attachement .disabled-file').after('<span for="file" generated="true" class="help-block" style="margin-top: 37px;width: 100%;">Notice attachment is required.</span>');
    //         return false;
    //     }
    //     $(this).submit();
    //     return true;
    // });

     /*input style */
     $(document).on('click', '.file-input-browse', function() {
        var file = $(this).parent().parent().parent().find('.file-input');
        file.trigger('click');
    });
    $(document).on('change', '.file-input', function() {
        readURL(this);
        $(this).closest('.input-group').find('.form-control').val($(this).val().replace(/C:\\fakepath\\/i, ''));
    });

    function readURL(input) {
        if (input.files && input.files[0]) {
            var fr = new FileReader;
            fr.onload = function(e) {
                var data = fr.result;
                closestImg = $(input).closest('.input-group');
                closestImg = closestImg.find('.file-input-img-span img');
                var node = closestImg.attr('src', e.target.result);
                var image = new Image();
                image.src = data;
                image.onload = function() {
                    /*EXIF.getData(image, function() {
                        var orientation = EXIF.getTag(this, "Orientation");
                        switch (orientation) {
                            case 3:
                                node.css('transform', 'rotate(180deg)');
                                break;
                            case 6:
                                node.css('transform', 'rotate(90deg)');
                                break;
                            case 8:
                                node.css('transform', 'rotate(-90deg)');
                                break;
                        }
                    });*/
                };
                $('.confomation_box').show();
                $('.edit-img .change-link').hide();
            };
            fr.readAsDataURL(input.files[0]);
        }
    }
    // $('select[name=state_id]').change(function() {
    //     if($(this).val() !=''){
    //         var url = '{{ url('states') }}/' + $(this).val() + '/cities/';
    //         $.get(url, function(data) {
    //             var select = $('form select[name= city_id]');
    //             select.empty();

    //             $.each(data,function(key, value) {
    //                 select.append('<option value=' + value.id + '>' + value.city + '</option>');
    //             });
    //         });
    //     }else{
    //         // var select = $('form select[name= city_id]');
    //         // select.empty();
    //         // select.append($("<option value=''>City</option>"));
    //         var url = '{{ url('city') }}/cities/';
    //         $.get(url, function(data) {
    //             var select = $('form select[name= city_id]');
    //             select.empty();
    //             select.append('<option value="">City</option>');
    //             $.each(data,function(key, value) {
    //                 select.append('<option value=' + value.id + '>' + value.city + '</option>');
    //             });
    //         });
    //     }
       
    // });
      
    
    var timer;
    //COMMON SWITCH ENABLE/DISABLE
    $(document).on('click', '.switch', function() {
    window.clearTimeout(timer);
   
    ele = $(this);
    var switchCheck;
    // if(('.switch').checked){
    //     switchCheck = '1';
    //     alert();
    // }else{
    //      switchCheck = '0';
    // }
    // console.log(switchCheck);return 
    id = $(this).closest('tr').attr('id').replace('data-', '');
    checked = $(ele).find('.switch-radio').removeAttr("checked");
    form_data = new FormData();
    form_data.append('id', id);
    form_data.append('tbl', $("#hdn").val());
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    $.ajax({
        dataType: 'json',
        cache: false,
        contentType: false,
        processData: false,
        data: form_data,
        type: 'post',
        url: siteUrl + '/status',
        success: function(obj) {
            if (obj.code == 1) {
                if ($(ele).hasClass('on')) {
                    $(ele).removeClass('on');
                } else {
                    $(ele).addClass('on');
                }
            }
            else {
                errormsg(obj.message, 5000);
            }
        },
        error: function(obj) {
            errormsg(csrf_error);
        },
    });
    });
    // COMMON FREE/PAID STATUS TOGGLE
    $(document).off('change', '.paid-switch').on('change', '.paid-switch', function() {
        var ele = $(this);
        var id = ele.data('id') || $(this).closest('tr').attr('id').replace('data-', '');
        var tbl = ele.data('table') || $("#hdn").val();
        var form_data = new FormData();
        form_data.append('id', id);
        form_data.append('tbl', tbl);
        ele.prop('disabled', true);
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            url: ((typeof siteUrl !== 'undefined') ? siteUrl : (window.location.origin + '/admin')) + '/status-paid',
            success: function(obj) {
                ele.prop('disabled', false);
                if (obj.code == 1) {
                    var badge = $('#paid-badge-' + id);
                    if (obj.is_paid === 'paid') {
                        badge.removeClass('badge-success').addClass('badge-warning').text('Paid');
                        ele.prop('checked', true);
                    } else {
                        badge.removeClass('badge-warning').addClass('badge-success').text('Free');
                        ele.prop('checked', false);
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.success(obj.message || 'Access status updated successfully');
                    }
                } else {
                    ele.prop('checked', !ele.prop('checked'));
                    if (typeof errormsg === 'function') {
                        errormsg(obj.message || 'Failed to update access status', 5000);
                    }
                }
            },
            error: function() {
                ele.prop('disabled', false);
                ele.prop('checked', !ele.prop('checked'));
                if (typeof errormsg === 'function') {
                    errormsg('Something went wrong while updating access status', 5000);
                }
            }
        });
    });

    // PLAN STATUS SWITCH
    $(document).off('change', '.plan-status-switch').on('change', '.plan-status-switch', function() {
        var ele = $(this);
        var planId = ele.data('id') || ele.closest('tr').attr('id').replace('plan-row-', '');
        var badge = $('#status-badge-' + planId);
        var baseAdminUrl = (typeof siteUrl !== 'undefined') ? siteUrl : (window.location.origin + '/admin');

        ele.prop('disabled', true);
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
            url: baseAdminUrl + '/plans/toggle-status',
            type: 'POST',
            data: { id: planId },
            dataType: 'json',
            success: function(res) {
                ele.prop('disabled', false);
                if (res.code == 1) {
                    if (res.is_active) {
                        badge.removeClass('badge-danger').addClass('badge-success').text('Active');
                        ele.prop('checked', true);
                    } else {
                        badge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                        ele.prop('checked', false);
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.success(res.message);
                    }
                } else {
                    ele.prop('checked', !ele.prop('checked'));
                    if (typeof errormsg === 'function') {
                        errormsg(res.message || 'Failed to update plan status', 5000);
                    }
                }
            },
            error: function() {
                ele.prop('disabled', false);
                ele.prop('disabled', false);
                ele.prop('checked', !ele.prop('checked'));
                if (typeof errormsg === 'function') {
                    errormsg('Failed to update plan status', 5000);
                }
            }
        });
    });

    // PLAN IN DEVELOPMENT SWITCH
    $(document).off('change', '.plan-indev-switch').on('change', '.plan-indev-switch', function() {
        var ele = $(this);
        var planId = ele.data('id') || ele.closest('tr').attr('id').replace('plan-row-', '');
        var badge = $('#indev-badge-' + planId);
        var baseAdminUrl = (typeof siteUrl !== 'undefined') ? siteUrl : (window.location.origin + '/admin');

        ele.prop('disabled', true);
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
            url: baseAdminUrl + '/plans/toggle-development',
            type: 'POST',
            data: { id: planId },
            dataType: 'json',
            success: function(res) {
                ele.prop('disabled', false);
                if (res.code == 1) {
                    if (res.in_development) {
                        badge.removeClass('badge-secondary').addClass('badge-primary').text('In Dev');
                        ele.prop('checked', true);
                    } else {
                        badge.removeClass('badge-primary').addClass('badge-secondary').text('Live');
                        ele.prop('checked', false);
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.success(res.message);
                    }
                } else {
                    ele.prop('checked', !ele.prop('checked'));
                    if (typeof errormsg === 'function') {
                        errormsg(res.message || 'Failed to update plan development status', 5000);
                    }
                }
            },
            error: function() {
                ele.prop('disabled', false);
                ele.prop('disabled', false);
                ele.prop('checked', !ele.prop('checked'));
                if (typeof errormsg === 'function') {
                    errormsg('Failed to update plan development status', 5000);
                }
            }
        });
    });

    $(document).on('click','.navbar-toggle',function(e){
        e.stopPropagation();
        $(document).find('body').addClass('menu-open');
        
       
    })
    
    $('body,html').click(function(e){
        $(document).find('body').removeClass('menu-open');
       
    });
     // COMMON DELETE
     var currDeleteRowId = '';
     var currDeleteRowThat = '';
     $(document).on('click', '.delete', function() {
         currDeleteRowId = $(this).closest('tr').attr('id').replace('data-', '');
         currDeleteRowThat = $(this);
         var module = $(this).data('module');
         $('#delete_popup').modal('show');
         $('.modal-body').html("<p>Are you sure you want to delete this "+module+"? You cannot recover it back.</p>");
     });
     $('#delete_popup .confirm').on("click", function() 
     {
         var tbl = $("#hdn").val();
 
         form_data = new FormData();
         form_data.append('id', currDeleteRowId);
         form_data.append('tbl', tbl);
         $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
         $.ajax({
             dataType: 'json',
             cache: false,
             contentType: false,
             processData: false,
             data: form_data,
             type: 'post',
             url: siteUrl + '/delete',
             success: function(obj) 
             {
                 if (obj.code == 1) 
                 {
                     if(currDeleteRowThat.closest('.data').hasClass('not-read')) {
                         var count = parseInt($('#contact').text() - 1);
                         if(count > 0){
                             $('#contact').text(count);
                         }
                         else{
                             $('#contact').remove();
                         }
                     }                    
                     currDeleteRowThat.closest('.data').remove();              
                 }
                 else {
                     errormsg(obj.message, 5000);
                 }
             },
             error: function(obj) {
                 errormsg(csrf_error);
             },
         });
         $('#delete_popup').modal('hide');
     });
 
  
});