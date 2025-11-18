<?php
include 'db.php';
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="payments_export.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['id','employee','amount','payment_date','method','note']);
$res = $conn->query("SELECT payments.*, employees.fullname FROM payments JOIN employees ON payments.employee_id=employees.id ORDER BY payments.payment_date DESC");
while($r=$res->fetch_assoc()){
  fputcsv($out, [$r['id'],$r['fullname'],$r['amount'],$r['payment_date'],$r['method'],$r['note']]);
}
fclose($out);
exit;
?>