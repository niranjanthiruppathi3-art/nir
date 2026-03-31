<?php
include './patientheader.php';
$rs = mysqli_query($link, "select t.docuserid,special,name,gender,t.dt,t.dtiming from dtimings t,newdoctor d where t.docuserid=d.userid order by special") or die(mysqli_error($link));
echo "<div class='scrolldiv'><table class='report_tab' style='float:none;margin:auto;min-width:700px;'><thead><tr><th colspan='6'>DOCTOR TIMINGS<tr><th>Doctor Id<th>Specialist<th>Name<th>Gender<th>Date<th>Timing</thead><tbody>";
                    while($r = mysqli_fetch_row($rs)) {
                        echo "<tr>";
                        foreach($r as $k=>$rr) {                           
                            echo "<td>$rr";
                        }
                    }
echo "</tbody></table></div>";
mysqli_free_result($rs);
include './footer.php';
?>