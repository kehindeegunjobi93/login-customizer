
    jQuery(document).ready(function($) {
        // Handle color picker changes
        $(".slc-color-picker").on("input", function() {
            var target = $(this).data("target");
            var value = $(this).val();
            
            switch(target) {
                case "background":
                    $(".slc-preview").css("background-color", value);
                    break;
                case "button":
                    $(".login-preview .button").css("background-color", value);
                    break;
                case "text":
                    $(".login-preview label, .login-preview .preview-text").css("color", value);
                    break;
            }
        });
        
        // Handle logo upload preview
        $("#slc-logo-input").on("change", function() {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $(".login-preview h1 a").css({
                        "background-image": "url(" + e.target.result + ")"
                    });
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Set initial logo if it exists
        var currentLogo = $("#current-logo").val();
        if (currentLogo) {
            $(".login-preview h1 a").css({
                "background-image": "url(" + currentLogo + ")"
            });
        }
    });
    