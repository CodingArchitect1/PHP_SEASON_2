<?php
session_start();
if(isset($_SESSION["email"])) {
    $email = $_SESSION["email"];
}else{
    echo "<script>window.location.href='../';</script>";
}
include("../connections.php");
include("nav.php");

$check = $checkErr ="";
if(isset($_POST["btnSubmit"])) {
    if(empty($_POST["check"])) {
        $checkErr = "Select at least one. ";
    }else{
        $check = $_POST["check"];
    }

    if($check) {
        echo "<br><br>";

        foreach($check as $new_check) {
            echo $new_check . "<Br>";
        }

    }
}
?>

<hr>
<form method="POST">

<input type="checkbox" name="check[]" value="Coca Cola"> Coca Cola <Br>
<input type="checkbox" name="check[]" value="Royal"> Royal <Br>
<input type="checkbox" name="check[]" value="Sprite"> Sprite <Br>
<input type="checkbox" name="check[]" value="Mountain Dew"> Mountain Dew <Br>
<input type="checkbox" name="check[]" value="Red Bull"> Red Bull <Br>
<input type="checkbox" name="check[]" value="Monster"> Monster <Br>
<input type="checkbox" name="check[]" value="Cobra"> Cobra <Br>
<input type="checkbox" name="check[]" value="Sting"> Sting <Br>
<input type="checkbox" name="check[]" value="San Miguel Pale Pilsen"> San Miguel Pale Pilsen <Br>
<input type="checkbox" name="check[]" value="San Mig Light"> San Mig Light <Br>
<input type="checkbox" name="check[]" value="Red Horse"> Red Horse <Br>
<input type="checkbox" name="check[]" value="Emperador Brandy"> Emperador Brandy <Br>
<input type="checkbox" name="check[]" value="Ginebra San Miguel"> Ginebra San Miguel <Br>
<input type="checkbox" name="check[]" value="Tanduay Rum"> Tanduay Rum <Br>
<input type="checkbox" name="check[]" value="Alfonso Brandy"> Alfonso Brandy <Br>
<input type="submit" name="btnSubmit" value="Submit">

</form>
<hr>

<script type="text/javascript">
    var Category = {
        "Car": ["Honda","Toyota","Ford","Kia","Mitsubishi","BYD","Hyundai"],
        "Food": ["Pasta","Burger","Pastry","Rice Meal"],
        "Beer": ["Red San Miguel Pale Pilsen","San Mig Light","Red Horse"],
        "Beverages": ["Coca Cola","Royal","Sprite","Mountain Dew","Red Bull","Monster", "Cobra", "Sting"],
        "Liquors": ["Emperador Brandy","Ginebra San Miguel","Tanduay Rum","Alfonso Brandy"],
    }

    function category(value) {
        if(value.length == 0) document.getElementById("choice").innerHTML ="<option></option>";
    else{
        var category_options = "";
        for(category_name in Category[value]) {
            category_options += "<option name='choice' value='" + Category[value][category_name] + "'>" + Category[value][category_name] + "</option>";
        }
        document.getElementById("choice").innerHTML = category_options;
    }
}

</script>

<select name="category" id="category" onchange="category(this.value);">
    <option name="category" value="">Select Category by Clicking Here.</option>

    <option name="category" value="Car">Car</option>
    <option name="category" value="Food">Food</option>
    <option name="category" value="Beer">Beer</option>
    <option name="category" value="Beverages">Beverages</option>
    <option name="category" value="Liquors">Liquors</option>
</select>

<select name="choice" id="choice">
    <option name="choice" value="">Select Category First.</option>
</select>