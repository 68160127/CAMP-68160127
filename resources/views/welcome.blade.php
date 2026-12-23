<!DOCTYPE html>
<html>
<head>
    <title>Workshop #HTML - FORM </title>
    <link rel="styelsheet" href="/assets/mystyle.css">
</head>
<body>
    <h1>Workshop #HTML - FORM</h1>
</body>
<body>
    <form>

<table>

<tr>
    <td>ชื่อ</td>
    <td><input type="text" name="firstname"></td>
</tr>
<tr>
    <td>นามสกุล</td>
    <td><input type="text" name="lastname"></td>
</tr>
<tr>
   <td><label for="booking-date">วัน/เดือน/ปีเกิด</label></td>
   <td><input type="date" id="booking-date" name="booking-date" value="dd/mm/yyyy" min="2026-01-01" max="2026-12-31"></td>

</tr>
<tr>
    <td>อายุ</td>
    <td><input type="text" name="yearold"></td>
</tr>
<tr>
    <td>เพศ</td>
    <td>
        <input type="radio" id="radio-m" name="gender" value="m">
        <label for="radio-m">ชาย</label>

        <input type="radio" id="radio-f" name="gender" value="f">
        <label for="radio-f">หญิง</label>
    </td>
</tr>
<tr>
    <td>รูป</td>
    <td><input type="text" name="firstname"></td>
</tr>
<tr>
    <td>ที่อยู่</td>
    <td><input type="text" name="firstname"></td>
</tr>
</body>

</form>




</html>
<style>
    h1 {
    color: #b700ff;
}

</style>
