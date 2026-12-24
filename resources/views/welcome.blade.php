
<!DOCTYPE html>
<html>
<head>
    <title>Workshop #HTML - FORM</title>
    <link rel="stylesheet" href="/assets/mystyle.css">
</head>

<body>

    <div class="container">

        <h1>Workshop #HTML - FORM</h1>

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
                    <td>
                        <input type="date" id="booking-date"
                        name="booking-date"
                        min="2026-01-01" max="2026-12-31">
                    </td>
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
                    <td><input type="file" name="picture"></td>
                </tr>

                <tr>
                    <td>ที่อยู่</td>
                    <td><textarea name="address"></textarea></td>
                </tr>

                <tr>
                    <td>สีที่ชอบ</td>
                    <td>
                        <select name="color">
                            <option>สีแดง</option>
                            <option>สีฟ้า</option>
                            <option>สีเขียว</option>
                            <option>สีชมพู</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                        <input type="radio" name="music" value="เพื่อชีวิต">เพื่อชีวิต
                        <input type="radio" name="music" value="ลูกทุ่ง">ลูกทุ่ง
                        <input type="radio" name="music" value="อื่นๆ">อื่นๆ
                    </td>
                </tr>

            </table>

            <p>
                <input type="checkbox" name="consent">
                ยินยอมให้เก็บข้อมูล
            </p>

            <div class="buttons">
                <button type="reset">Reset</button>
                <button type="submit">Submit</button>
            </div>

        </form>

    </div>

</body>
</html>
