$(function () {
    jQuery.validator.setDefaults({
        highlight: function (element) {
            if ($(element).closest(".input-group").length) {
                $(element).closest(".input-group").addClass("has-error");
            } else if($(document).find('#user_id').length){
                $(document).find('.user-select .select2-container').addClass("has-error");
            } 
            else if($('textarea').length > 0 ){
                    if($(element).parent().find('#cke_meeting_link_input').length > 0){
                        $(element).parent().find('#cke_meeting_link_input').addClass("has-error");
                    }else if($(element).parent().find('#cke_recording_link').length > 0){
                        $(element).parent().find('#cke_recording_link').addClass("has-error");
                    }else{
                        $(element).parent().addClass("has-error");
                    }
                    
            }else{
                $(element).parent().addClass("has-error");
            }
        },
        unhighlight: function (element) {
            if ($(element).closest(".input-group").length) {
                $(element).closest(".input-group").removeClass("has-error");
            }else if($(document).find('#user_id').length){
              //  $(document).find('.user-select .select2-container').removeClass("has-error");
            }
             else {
                $(element).parent().removeClass("has-error");
            }
        },
        errorElement: "span",
        errorClass: "help-block",
        errorPlacement: function (error, element) {
            if (element.closest(".input-group").length) {
                if (
                    element.closest(".input-group").parent().find(".help-block")
                        .length
                ) {
                    element
                        .closest(".input-group")
                        .parent()
                        .find(".help-block")
                        .remove();
                }
                error.insertAfter(element.closest(".input-group"));
            } else {
                if (element.parent(".has-error").find(".help-block").length) {
                    element.parent(".has-error").find(".help-block").remove();
                }
                if($(document).find('.user-select #user_id').length){
                    console.log($(document).find('.user-select .select2-container.has-error '));
                    error.insertAfter( $(document).find('.user-select .select2-container.has-error '));
                }
                if($('textarea').length > 0 ){
                    if($(element).parent().find('#cke_meeting_link_input').length > 0){
                        error.insertAfter(element.parent().find('#cke_meeting_link_input'));
                    }else if($(element).parent().find('#cke_recording_link').length > 0){
                        error.insertAfter(element.parent().find('#cke_recording_link'));
                    }else{
                        error.insertAfter(element);
                    }
                    
                }else{
                    error.insertAfter(element);
                }
                
            }
        },
        onfocusout: false,
    });


    function scrollOnError(validator) {
        $("html, body").animate(
            {
                scrollTop: $(validator.errorList[0].element).offset().top,
            },
            "slow",
            function () {
                validator.errorList[0].element.focus();
            }
        );
    }

    jQuery.validator.addMethod(
        "email",
        function (value, element) {
            return (
                this.optional(element) ||
                (/^[a-z0-9]+([-._][a-z0-9]+)*@([a-z0-9]+(-[a-z0-9]+)*\.)+[a-z]{2,4}$/.test(
                    value
                ) &&
                    /^(?=.{1,64}@.{4,64}$)(?=.{6,100}$).*/.test(value))
            );
        },
        "Invalid email address"
    );

    $.validator.addMethod(
        "allowNumericWithDecimal",
        function (value, element) {
            return (
                this.optional(element) ||
                value == value.match(/^\+?[0-9]*\.?[0-9]+$/)
            );
        },
        "Please Enter only digits."
    );
    $.validator.addMethod(
        "allowNumeric",
        function (value, element) {
            return (
                this.optional(element) ||
                value == value.match( /^\d*$/)
            );
        },
        "Please Enter only digits."
    );

    $.validator.addMethod(
        "alphabetsSpace",
        function (value, element) {
            return this.optional(element) || value.match(/^[a-zA-Z ]*$/);
        },
        "Only alphabets are allowed."
    );
    $.validator.addMethod(
        "mobile",
        function (value, element) {
            return this.optional(element) || value.match(/^[0-9]{10}$/);
        },
        "Enter only 10 digits as mobile number."
    );
    $("#frm_marketing").validate({
        rules: {
            file: {
                required: function(element) {
                    return $("#vimeo_link").val() == "";
                }
            },
            marketing_category_id:{
                required: true
            }
           
        },
        messages: {
            file: {
                required: "Poster upload is required.",
            },
            marketing_category_id:{
                required: 'Marketing category is required'
            }

        }
    });
    $("#frm_marketing_edit").validate({
        rules: {
           
            marketing_category_id:{
                required: true
            }
           
        },
        messages: {
           
            marketing_category_id:{
                required: 'Marketing category is required'
            }

        }
    });
    $("#frm_marketing_video").validate({
        rules: {
            marketing_video_category_id: {
                required: true
            },
            youtube_link: {
                url: true
            },
            vimeo_link: {
                url: true
            },
            file: {
                required: function() {
                    return $("#youtube_link").val() == "" && $("#vimeo_link").val() == "";
                }
            }
        },
        messages: {
            marketing_video_category_id: {
                required: "Video category is required."
            },
            youtube_link: {
                url: "Please enter a valid YouTube URL."
            },
            vimeo_link: {
                url: "Please enter a valid Vimeo URL."
            },
            file: {
                required: "Please provide either a YouTube Link, Vimeo Link, or Thumbnail Image."
            }
        }
    });

    $("#frm_marketing_video_edit").validate({
        rules: {
            marketing_video_category_id: {
                required: true
            },
            youtube_link: {
                url: true
            },
            vimeo_link: {
                url: true
            }
        },
        messages: {
            marketing_video_category_id: {
                required: "Video category is required."
            },
            youtube_link: {
                url: "Please enter a valid YouTube URL."
            },
            vimeo_link: {
                url: "Please enter a valid Vimeo URL."
            }
        }
    });

    $("#frm_marketing_video_cat").validate({
        rules: {
            category_name: {
                required: true
            }
        },
        messages: {
            category_name: {
                required: "Category name is required."
            }
        }
    });

    $("#frm_slider").validate({
        rules: {
            file: {
                required: true,
            },
           
        },
        messages: {
            file: {
                required: "Slider upload is required.",
            },
          
        }
    });
    $("#frm_bottom_slider").validate({
        rules: {
            file: {
                required: true,
            },
           
        },
        messages: {
            file: {
                required: "Slider upload is required.",
            },
          
        }
    });
    $("#frm_download").validate({
        rules: {
            file: {
                required: true,
            },
            download_category_id:{
                required: true
            }
           
        },
        messages: {
            file: {
                required: "Poster upload is required.",
            },
            download_category_id:{
                required: 'Download category is required'
            }
        }
    });
    $("#frm_download_edit").validate({
        rules: {
            download_category_id:{
                required: true
            }
           
        },
        messages: {
            download_category_id:{
                required: 'Download category is required'
            }
        }
    });
    $("#frm_proposal").validate({
        rules: {
            client_name: {
                required: true,
            },
            mobile:{
                required: true
            },
            date:{
                required: true
            },
            time:{
                required: true
            },
            plan_name:{
                required: true
            },
            plan_year:{
                required: true
            },
           
        },
        messages: {
            client_name: {
                required: "Client name upload is required.",
            },
            mobile:{
                required: 'Mobile is required'
            },
            date:{
                required: 'Date is required'
            },
            time:{
                required: 'Time is required'
            },
            plan_name:{
                required: 'Plan name is required'
            },
            plan_year:{
                required: 'Plan year is required'
            },
        }
    });
    $("#frm_download_cat").validate({
        rules: {
            category_name: {
                required: true,
            },
           
        },
        messages: {
            category_name: {
                required: "Category name is required.",
            },
          
        }
    });
    
    $("#frm_marketing_cat").validate({
        rules: {
            category_name: {
                required: true,
            },
           
        },
        messages: {
            category_name: {
                required: "Category name is required.",
            },
          
        }
    });
    $("#frm_sales_tools").validate({
        rules: {
            file: {
                required: true,
            },
            sales_tools_category_id:{
                required: true
            }
           
        },
        messages: {
            file: {
                required: "Poster upload is required.",
            },
            sales_tools_category_id:{
                required: 'Sales Tools category is required'
            }
        }
    });
    $("#frm_download_edit").validate({
        rules: {
            download_category_id:{
                required: true
            }
           
        },
        messages: {
            sales_tools_category_id:{
                required: 'Sales Tools category is required'
            }
        }
    });
    $("#frm_sales_cat").validate({
        rules: {
            category_name: {
                required: true,
            },
           
        },
        messages: {
            category_name: {
                required: "Category name is required.",
            },
          
        }
    });
    $("#frm_other_calculators").validate({
        rules: {
            other_calculator_category_id: {
                required: true
            },
            link: {
                required: true
            }
        },
        messages: {
            other_calculator_category_id: {
                required: "Category is required"
            },
            link: {
                required: "Link is required"
            }
        }
    });
    $("#frm_other_calculators_edit").validate({
        rules: {
            other_calculator_category_id: {
                required: true
            },
            link: {
                required: true
            }
        },
        messages: {
            other_calculator_category_id: {
                required: "Category is required"
            },
            link: {
                required: "Link is required"
            }
        }
    });
    $("#frm_content_type").validate({
        rules: {
            name: {
                required: true
            }
        },
        messages: {
            name: {
                required: "Content type name is required."
            }
        }
    });
    $("#frm_content_type_edit").validate({
        rules: {
            name: {
                required: true
            }
        },
        messages: {
            name: {
                required: "Content type name is required."
            }
        }
    });

    $("#frm_other_calculators_cat").validate({
        rules: {
            category_name: {
                required: true
            }
        },
        messages: {
            category_name: {
                required: "Category name is required."
            }
        }
    });
    $("#frm_help_cat").validate({
        rules: {
            category_name: {
                required: true,
            },
           
        },
        messages: {
            category_name: {
                required: "Category name is required.",
            },
          
        }
    });
    $("#frm_help").validate({
        rules: {
            help_category_id:{
                required: true
            },
            title:{
                required: true,
                maxlength:200
            }
           
        },
        messages: {
            help_category_id:{
                required: 'Help category is required',
                maxlength:"Maximum 200 characters are allowed"
            },
            title:{
                required: 'Title is required',
                maxlength:"Maximum 200 characters are allowed"
            }
        }
    });
    $("#frm_proposal_status").validate({
        rules: {
            status:{
                required: true
            },
           
        },
        messages: {
            status:{
                required: 'Proposal status is required',
            },
        }
    });
    $("#frm_servicing_tools").validate({
        rules: {
            file: {
                required: true,
            },
            servicing_tools_category_id:{
                required: true
            }
           
        },
        messages: {
            file: {
                required: "Poster upload is required.",
            },
            servicing_tools_category_id:{
                required: 'Servicing Tools category is required'
            }
        }
    });
    $("#frm_servicing_cat").validate({
        rules: {
            category_name: {
                required: true,
            },
           
        },
        messages: {
            category_name: {
                required: "Category name is required.",
            },
          
        }
    });
});
