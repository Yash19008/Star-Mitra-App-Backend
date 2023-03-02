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

    $.validator.addMethod(
        "validatePostelcode",
        function (value, element) {
            var patt =
                /\b((?:(?:gir)|(?:[a-pr-uwyz])(?:(?:[0-9](?:[a-hjkpstuw]|[0-9])?)|(?:[a-hk-y][0-9](?:[0-9]|[abehmnprv-y])?)))) ?([0-9][abd-hjlnp-uw-z]{2})\b/i;

            return (res = patt.test(value));
        },
        "Invalid postel code."
    );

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

    $.validator.addMethod("filesize", function (value, element, param) {
        // param = size (en bytes)
        // element = element to validate (<input>)
        // value = value of the element (file name)
        return this.optional(element) || element.files[0].size <= param;
    });

    $.validator.addMethod(
        "phoneUK",
        function (phone_number, element) {
            return (
                this.optional(element) ||
                (phone_number.length > 9 &&
                    phone_number.match(
                        /^(\+44\s?7\d{3}|\(?07\d{3}\)?)\s?\d{3}\s?\d{3}$/
                    ))
            );
        },
        "Please specify a valid phone number"
    );

    $.validator.addMethod(
        "alpha",
        function (value, element) {
            return (
                this.optional(element) || value == value.match(/^[a-zA-Z]+$/)
            );
        },
        "Only alphabets are allowed."
    );

    $.validator.addMethod("checklower", function (value) {
        return /[a-z]/.test(value);
    });
    $.validator.addMethod("checkupper", function (value) {
        return /[A-Z]/.test(value);
    });
    $.validator.addMethod("checkdigit", function (value) {
        return /[0-9]/.test(value);
    });
    $.validator.addMethod("checkdigit", function (value) {
        return /[0-9]/.test(value);
    });
    $.validator.addMethod("checkspecialchar", function (value) {
        return /[!@#$%^&*(),.?":{}|<>]/.test(value);
    });

    $.validator.addMethod(
        "reasonSpace",
        function (value, element) {
            return (
                this.optional(element) ||
                value == value.match(/^[^-\s][a-zA-Z0-9_\s-]+$/)
            );
        },
        "Please Enter Valid Reason."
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
    $("#admin_login_form").validate({
        rules: {
            mobile: {
                required: true,
                mobile:true
            },
            password:{
                required: true,
            },
        },
        messages: {
            mobile: {
                required: "Mobile number is required.",
            },
            password:{
                required: 'Password is required.',
            },
        }
    });
    $("#admin_signup_form").validate({
        rules: {
            mobile: {
                required: true,  
                mobile: true,
                allowNumeric:true
            },
            mobile_otp: {
                required: true,
            }
        },
        messages: {
            mobile: {
                required: "Mobile number is required.",
                minlength:"Minimum 10 digits are required.",
                maxlength: "Maximum 10 digits are allowed.",
            },
            mobile_otp: {
                required: "OTP is required.",
            }
        }
    })
    $("#admin_reset_form").validate({
        rules: {
            email: {
                required: true,
                email:true
            },
            password: {
                required: true,
                minlength:2,
                maxlength:10,
            },
            password_confirmation:{
                equalTo: "#password",
            },
        },
        messages: {
            email: {
                required: "Email is required.",
                email:'Invalid email address'
            },
            password:{
                required: "Password is required.",
                minlength:'Minimum 2 characters are required.',
                maxlength:'Maximum 10 characters are allowed.',
            },
            password_confirmation: {
                equalTo:'Confirm password must match with your password.'
            },
        },
    });
    $(document).find("#frm_user_add").validate({
        ignore: [],

        rules: {
            name:{
                required: true,
                maxlength: 255
            },
            mobile:{
                required: true,
                minlength:10,
                maxlength: 10
            },
            email: {
              required: true,
              maxlength: 100,
              email: true
            },
            password: {
              //  required: true,
                minlength:2,
                maxlength:10
            },
            userlevel_id:{
                required: true,
            },
        },
        messages: {
            name: {
                required: 'Name  field is required.',
                maxlength: 'Maximum 255 characters are allowed.',
            },
            mobile: {
                required: 'Mobile field is required.',
                maxlength: 'Maximum 255 characters are allowed.',
            },
            email: {
                required: 'Email field is required.',
                maxlength: 'Maximum 100 characters are allowed.',
            },
            password: {
                required: 'Password field is required.',
                minlength:'Minimum 2 characters are required.',
                maxlength: 'Maximum 10 characters are allowed',
            },
            userlevel_id:{
                required: 'User level field is required.',
            },
            
        },
    });
    $(document).find("#frm_user_edit").validate({
        ignore: [],

        rules: {
            name:{
                required: true,
                maxlength: 255
            },
            mobile:{
                required: true,
                minlength:10,
                maxlength: 10
            },
            email: {
              required: true,
              maxlength: 100,
              email: true
            },
            password: {
                minlength:2,
                maxlength:10
            },
            userlevel_id:{
                required: true,
            },
        },
        messages: {
            name: {
                required: 'Name  field is required.',
                maxlength: 'Maximum 255 characters are allowed.',
            },
            mobile: {
                required: 'Mobile field is required.',
                maxlength: 'Maximum 255 characters are allowed.',
            },
            email: {
                required: 'Email field is required.',
                maxlength: 'Maximum 100 characters are allowed.',
            },
            password: {
                minlength:'Minimum 2 characters are required.',
                maxlength: 'Maximum 10 characters are allowed',
            },
            userlevel_id:{
                required: 'User level field is required.',
            },
            
        },
    });
    $("#admin_forgot_form").validate({
        rules: {
            email: {
                required: true,
                email:true
            },
        },
        messages: {
            email: {
                required: "Email is required.",
                email:'Invalid email address'
            },
        }
    });
    $(document).find("#frm_category").validate({
        rules: {
            name:{
                required: true,
                maxlength: 255
            },
            parent_id:{
                required: true,
            },
          
        },
        messages: {
            name: {
                required: 'Name  field is required.',
                maxlength: 'Maximum 255 characters are allowed.',
            },
            parent_id: {
                required: 'Parent Category field is required.',
            },
       
        },
    });
    $(document).find("#frm_brand").validate({
        rules: {
            name:{
                required: true,
                maxlength: 255
            },
            type:{
                required: true,
            },
          
        },
        messages: {
            name: {
                required: 'Name  field is required.',
                maxlength: 'Maximum 255 characters are allowed.',
            },
            type: {
                required: 'Type field is required.',
            },
       
        },
    });
    $(document).find("#frm_models").validate({
        rules: {
            brand_id:{
                required: true,
            },
            name:{
                required: true,
                maxlength: 255,
            },
          
        },
        messages: {
            brand_id: {
                required: 'Brand field is required.',
            },
            name: {
                required: 'Name field is required.',
                maxlength: 'Maximum 255 characters are allowed.',
            },
       
        },
    });
    $(document).find("#frm_variant").validate({
        rules: {
            model_id:{
                required: true,
            },
            name:{
                required: true,
                maxlength: 255,
            },
            type:{
                required: true,
            },
          
        },
        messages: {
            model_id: {
                required: 'Model field is required.',
            },
            name: {
                required: 'Name field is required.',
                maxlength: 'Maximum 255 characters are allowed.',
            },
            type: {
                required: 'Type field is required.',
            },
       
        },
    });
});
