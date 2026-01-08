
jQuery.validator.addMethod("pwcheck",
function(value, element) {
   return /^[A-Za-z0-9\d=!\-@._*]+$/.test(value);
});         
 
$("#formValidation").validate({
 
rules:{
        school_name:{
            required: true,
            minlength: 5

        },
        gov_add:{
          required: true,
          minlength: 8

      },
      dist:{
        required: true,
        minlength: 3

    },
    
    telephone_number:{
    
    minlength: 8

},
        school_email:{
            required: true,
            email:true
        },
        sanstha_name:{
            required: true,
            minlength: 5

        },
        school_mobile :{
            number: true,
            minlength:10,
            maxlength:10


        },
        pincode :{
          number: true,
            minlength:6,
            maxlength:6

        },
        
        
        password: {
                required: true,
                pwcheck: true,
                minlength: 8
                
                
            },
            confirm_password: {
                required: true,
                
                minlength: 8,
                equalTo: "#password"
            }
        




 },
 messages: {
    school_name:{
    required: "please enter your school name",
    minlength: "please enter your school name"
  },
  gov_add:{
    required: "please enter Adress",
    minlength: "please enter Adress"
  },
  dist:{
    required: "please enter District name",
    minlength: "please enter District name"
  },
  telephone_number:{
    required: "please enter telephone number",
    minlength: "please enter telephone number"
  },
  sanstha_name:{
    required: "please enter your trust name",
    minlength: "please enter your trust name"
    
  },
  
  password:{
    required: "please enter your password",
    minlength: "please enter your 8 character password",
    pwcheck:"enter required format"
  },
  confirm_password:{
    required: "please enter your password",
    minlength: "password does not match"
  }
  ,
  school_email:"please enter your valid school email id",
    school_mobile:"please enter your valid school number",
    pincode:"please enter pincode",


 },
 


    submitHandler: function(form) {
      form.submit();
    }
});

                
