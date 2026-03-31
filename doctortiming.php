<?php
include './adminheader.php';
if(!isset($_POST['submit1'])) {
    $result = mysqli_query($link, "select userid,name,special from newdoctor order by special");
?>
<form name="f" action="doctortiming.php" method="post">
            <table class="center_tab">
                <thead>
                    <tr>
                        <th colspan="2">DOCTOR TIMING</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>Select Doctor</th>
                        <td>
                            <select name="docuserid">
                                <?php
                                while($row = mysqli_fetch_row($result)) {
                                    echo "<option value='$row[0]'>$row[2] - $row[1]</option>";
                                }
                                mysqli_free_result($result);
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th>Select Date</th>
                        <td><input type="date" name="dt" required></td>
                    </tr>
                    <tr>
                        <th>Enter Timing</th>
                        <td><input type="text" name="dtiming" required placeholder="09:00AM - 12:00PM"></td>
                    </tr>
                    </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="center">
                            <input type="submit" name="submit1" value="Update Timing">
                        </td>
                    </tr>
                </tfoot>
            </table>
        </form>
<?php
} else {
    extract($_POST);
    $result = mysqli_query($link, "select * from dtimings where docuserid='$docuserid'");
    if(mysqli_num_rows($result)>0) {
        mysqli_query($link, "update dtimings set dt='$dt',dtiming='$dtiming' where docuserid='$docuserid'");
    } else {
    mysqli_query($link, "insert into dtimings(docuserid,dt,dtiming) values('$docuserid','$dt','$dtiming')");
    }
    mysqli_free_result($result);
    echo "<div class='center'>Doctor Timing Stored Successfully...!<br><a href='doctortiming.php'>Back</a></div>";
}
include './footer.php';
?>