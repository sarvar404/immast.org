<?php
require_once("../../include/config.php");
require_once("../../class/tblOp.php");
$objEnq	= 	new tblOp("enquiry");
$enquiry = $objEnq->getAll();
$sr = 1;

$data = "<table border='1'>
                    <thead>
                        <tr>
                            <td>Sr. No.</td>
                            <td>Name</td>
                            <td>Email</td>
                            <td>Mobile</td>
                            <td>Specialty</td>
                            <td>Course</td>
                            <td>Date</td>
                        </tr>
                    <thead>
                    <tbody>";
foreach($enquiry as $row){
    $data.= "
                <tr>
                    <td>$sr</td>
                    <td>$row[name]</td>
                    <td>$row[email]</td>
                    <td>$row[phone]</td>
                    <td>$row[specialty]</td>
                    <td>$row[query]</td>
                    <td>$row[city]</td>
                    <td>$row[state]</td>
                    <td>".date("M d, Y", strtotime($row['created_at']))."</td>
                </tr>";
                $sr++;
}

$data.= "
                </tbody>
                </table>";

$name = 'Query-'. date('d-m-y');
header("Content-Type: application/xls");
header("Content-Disposition: attechment; filename=$name.xls");

echo $data;