<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include("connections.php");

$first_name = $middle_name = $last_name = $gender = $prefix = $seven_digit = $email = "";
$first_nameErr = $middle_nameErr = $last_nameErr = $genderErr = $prefixErr = $seven_digitErr = $emailErr = "";

if(isset($_POST["btnRegister"])){

    if(empty($_POST["first_name"])){
        $first_nameErr = "Required!";
    }else{
        $first_name = $_POST["first_name"];           
    }

    if(empty($_POST["middle_name"])){
        $middle_nameErr = "Required!";
    }else{
        $middle_name = $_POST["middle_name"];           
    }

    if(empty($_POST["last_name"])){
        $last_nameErr = "Required!";
    }else{
        $last_name = $_POST["last_name"];           
    }

    if(empty($_POST["gender"])){
        $genderErr = "Required!";
    }else{
        $gender = $_POST["gender"];           
    }

    if(empty($_POST["prefix"])){
        $prefixErr = "Required!";
    }else{
        $prefix = $_POST["prefix"];           
    }

    if(empty($_POST["seven_digit"])){
        $seven_digitErr = "Required!";
    }else{
        $seven_digit = $_POST["seven_digit"];           
    }

    if(empty($_POST["email"])){
        $emailErr = "Required!";
    }else{
        $email = $_POST["email"];           
    }

    if($first_name && $middle_name && $last_name && $gender && $prefix && $seven_digit && $email) {

        if(!preg_match("/^[a-zA-Z ]*$/", $first_name)){
            $first_nameErr = "Invalid Input, Only letters and space are allowed. ";
        }else{

            if(strlen($first_name) < 2 ) {
                $first_nameErr = "The first name you have typed is too short. ";
            }elseif(strlen($middle_name) < 2 ) {
                $middle_nameErr = "The middle name you have typed is too short. ";
            }elseif(strlen($last_name) < 2 ) {
                $last_nameErr = "The last name you have typed is too short. ";
            }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emailErr = "Invalid email format. ";
            }elseif(strlen($seven_digit) < 7 ) {
                $seven_digitErr = "There is a missing number. ";
            }else{

                function random_password($length = 5) {
                    $str = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ01234567890";
                    return substr(str_shuffle($str), 0, $length);
                }

                $password = random_password(8);

                require 'PHPMailer/src/Exception.php';
                require 'PHPMailer/src/PHPMailer.php';
                require 'PHPMailer/src/SMTP.php';

                $mail = new PHPMailer(true);

                $mail->IsSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'detorresmori1@gmail.com';
                $mail->Password = 'snatgionbbkpiiup';
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
                $mail->SMTPDebug = 0;

                $mail->setFrom('detorresmori1@gmail.com', 'Khristan Mori S. De Torres');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Default Password';
                $mail->Body = "Your password is: <font color='red'><b>$password</b></font>";

                if(!$mail->send()) {
                    echo 'Message could not be sent';
                    echo ' Mailer Error: ' .$mail->ErrorInfo;
                }else{

                    mysqli_query($connections, "INSERT INTO tbl_user
                    (first_name,middle_name,last_name,gender,prefix,seven_digit,email,password,account_type)
                    VALUES
                    ('$first_name','$middle_name','$last_name','$gender','$prefix','$seven_digit','$email','$password','2')");

                    echo "<script>window.location.href='success.php';</script>";
                }
            }
        }
    }
}

include("nav.php");
?>

<style>
    .error{
        color:red;
    }
</style>

<script type="application/javascript">
    function isNumberKey(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if(charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }
</script>

    <form method="POST">
        <center>
            <table border="0" width="50%">
                <tr><td><input type="text" name="first_name" placeholder="First name" value="<?php echo $first_name; ?>"><span class="error"><?php echo $first_nameErr; ?></span></td></tr>
                <tr><td><input type="text" name="middle_name" placeholder="Middle name"value="<?php echo $middle_name; ?>"><span class="error"><?php echo $middle_nameErr; ?></span></td></tr>
                <tr><td><input type="text" name="last_name" placeholder="Last name"value="<?php echo $last_name; ?>"><span class="error"><?php echo $last_nameErr; ?></span></td></tr>
 
                <tr>
                    <td>
                        <select name="gender">
                            <option name="gender" value="">Select Gender</option>
 
                            <option name="gender" value="Male" <?php if($gender == "Male") {echo "selected"; } ?> >Male</option>
                            <option name="gender" value="Female" <?php if($gender == "Female") {echo "selected"; } ?> >Female</option>
                        </select> <span class="error"><?php echo $genderErr; ?></span>
                    </td>
                </tr>
 
                <tr>
                    <td>
                        <select name="prefix">
                            <option name="prefix" id="prefix" value="">Network Provider (Globe, Smart, Sun, TNT, TM etc.)</option>
                           
                        <option value="0817" <?php if($prefix=="0817") echo "selected"; ?>>0817</option>
                        <option value="0904" <?php if($prefix=="0904") echo "selected"; ?>>0904</option>
                        <option value="0905" <?php if($prefix=="0905") echo "selected"; ?>>0905</option>
                        <option value="0906" <?php if($prefix=="0906") echo "selected"; ?>>0906</option>
                        <option value="0915" <?php if($prefix=="0915") echo "selected"; ?>>0915</option>
                        <option value="0916" <?php if($prefix=="0916") echo "selected"; ?>>0916</option>
                        <option value="0917" <?php if($prefix=="0917") echo "selected"; ?>>0917</option>
                        <option value="0926" <?php if($prefix=="0926") echo "selected"; ?>>0926</option>
                        <option value="0927" <?php if($prefix=="0927") echo "selected"; ?>>0927</option>
                        <option value="0935" <?php if($prefix=="0935") echo "selected"; ?>>0935</option>
                        <option value="0936" <?php if($prefix=="0936") echo "selected"; ?>>0936</option>
                        <option value="0937" <?php if($prefix=="0937") echo "selected"; ?>>0937</option>
                        <option value="0945" <?php if($prefix=="0945") echo "selected"; ?>>0945</option>
                        <option value="0953" <?php if($prefix=="0953") echo "selected"; ?>>0953</option>
                        <option value="0954" <?php if($prefix=="0954") echo "selected"; ?>>0954</option>
                        <option value="0955" <?php if($prefix=="0955") echo "selected"; ?>>0955</option>
                        <option value="0956" <?php if($prefix=="0956") echo "selected"; ?>>0956</option>
                        <option value="0965" <?php if($prefix=="0965") echo "selected"; ?>>0965</option>
                        <option value="0966" <?php if($prefix=="0966") echo "selected"; ?>>0966</option>
                        <option value="0967" <?php if($prefix=="0967") echo "selected"; ?>>0967</option>
                        <option value="0975" <?php if($prefix=="0975") echo "selected"; ?>>0975</option>
                        <option value="0976" <?php if($prefix=="0976") echo "selected"; ?>>0976</option>
                        <option value="0977" <?php if($prefix=="0977") echo "selected"; ?>>0977</option>
                        <option value="0978" <?php if($prefix=="0978") echo "selected"; ?>>0978</option>
                        <option value="0979" <?php if($prefix=="0979") echo "selected"; ?>>0979</option>
                        <option value="0994" <?php if($prefix=="0994") echo "selected"; ?>>0994</option>
                        <option value="0995" <?php if($prefix=="0995") echo "selected"; ?>>0995</option>
                        <option value="0996" <?php if($prefix=="0996") echo "selected"; ?>>0996</option>
                        <option value="0997" <?php if($prefix=="0997") echo "selected"; ?>>0997</option>
                        <option value="0907" <?php if($prefix=="0907") echo "selected"; ?>>0907</option>
                        <option value="0908" <?php if($prefix=="0908") echo "selected"; ?>>0908</option>
                        <option value="0909" <?php if($prefix=="0909") echo "selected"; ?>>0909</option>
                        <option value="0910" <?php if($prefix=="0910") echo "selected"; ?>>0910</option>
                        <option value="0911" <?php if($prefix=="0911") echo "selected"; ?>>0911</option>
                        <option value="0912" <?php if($prefix=="0912") echo "selected"; ?>>0912</option>
                        <option value="0913" <?php if($prefix=="0913") echo "selected"; ?>>0913</option>
                        <option value="0914" <?php if($prefix=="0914") echo "selected"; ?>>0914</option>
                        <option value="0918" <?php if($prefix=="0918") echo "selected"; ?>>0918</option>
                        <option value="0919" <?php if($prefix=="0919") echo "selected"; ?>>0919</option>
                        <option value="0920" <?php if($prefix=="0920") echo "selected"; ?>>0920</option>
                        <option value="0921" <?php if($prefix=="0921") echo "selected"; ?>>0921</option>
                        <option value="0928" <?php if($prefix=="0928") echo "selected"; ?>>0928</option>
                        <option value="0929" <?php if($prefix=="0929") echo "selected"; ?>>0929</option>
                        <option value="0930" <?php if($prefix=="0930") echo "selected"; ?>>0930</option>
                        <option value="0938" <?php if($prefix=="0938") echo "selected"; ?>>0938</option>
                        <option value="0939" <?php if($prefix=="0939") echo "selected"; ?>>0939</option>
                        <option value="0946" <?php if($prefix=="0946") echo "selected"; ?>>0946</option>
                        <option value="0947" <?php if($prefix=="0947") echo "selected"; ?>>0947</option>
                        <option value="0948" <?php if($prefix=="0948") echo "selected"; ?>>0948</option>
                        <option value="0949" <?php if($prefix=="0949") echo "selected"; ?>>0949</option>
                        <option value="0950" <?php if($prefix=="0950") echo "selected"; ?>>0950</option>
                        <option value="0951" <?php if($prefix=="0951") echo "selected"; ?>>0951</option>
                        <option value="0961" <?php if($prefix=="0961") echo "selected"; ?>>0961</option>
                        <option value="0963" <?php if($prefix=="0963") echo "selected"; ?>>0963</option>
                        <option value="0968" <?php if($prefix=="0968") echo "selected"; ?>>0968</option>
                        <option value="0969" <?php if($prefix=="0969") echo "selected"; ?>>0969</option>
                        <option value="0970" <?php if($prefix=="0970") echo "selected"; ?>>0970</option>
                        <option value="0981" <?php if($prefix=="0981") echo "selected"; ?>>0981</option>
                        <option value="0989" <?php if($prefix=="0989") echo "selected"; ?>>0989</option>
                        <option value="0998" <?php if($prefix=="0998") echo "selected"; ?>>0998</option>
                        <option value="0999" <?php if($prefix=="0999") echo "selected"; ?>>0999</option>
                        <option value="0895" <?php if($prefix=="0895") echo "selected"; ?>>0895</option>
                        <option value="0896" <?php if($prefix=="0896") echo "selected"; ?>>0896</option>
                        <option value="0897" <?php if($prefix=="0897") echo "selected"; ?>>0897</option>
                        <option value="0898" <?php if($prefix=="0898") echo "selected"; ?>>0898</option>
                        <option value="0991" <?php if($prefix=="0991") echo "selected"; ?>>0991</option>
                        <option value="0992" <?php if($prefix=="0992") echo "selected"; ?>>0992</option>
                        <option value="0993" <?php if($prefix=="0993") echo "selected"; ?>>0993</option>

                        </select> <span class="error"><?php echo $prefixErr; ?></span>
                        <input type="text" name="seven_digit" value="<?php echo $seven_digit; ?>" maxlength="7" placeholder="Other Seven Digit" onkeypress='return isNumberKey(event) ' >
                        <span class="error"><?php echo $seven_digitErr; ?></span>
                    </td>
                </tr>
 
                <tr>
                    <td>
                        <input type="text" name="email" value="<?php echo $email; ?>" placeholder="Email"><span class="error"><?php echo $emailErr; ?></span>
                    </td>
                </tr>
 
                <tr>
                    <td>
                        <hr>
                    </td>
                </tr>
 
                <tr>
                    <td>
                        <input type="submit" name="btnRegister" value="Register">
                    </td>
                </tr>
            </table>
        </center>
    </form>
</body>
</html>
