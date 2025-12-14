$(document).ready(function(){
    $("#form").submit(function(){
        let phone = $("input[name='phone']").val();

        if(phone.length < 10 || isNaN(phone)){
            alert("Enter a valid 10-digit phone number!");
            return false;
        }
    });
});