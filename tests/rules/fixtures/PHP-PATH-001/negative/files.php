<?php
// Same operations with safe paths.
$content = file_get_contents('/var/app/docs/' . basename($_GET['file']));
readfile('/var/app/docs/report.txt');
$fh = fopen('/var/app/uploads/' . intval($_POST['target']) . '.dat', 'w');
file_put_contents('/var/app/logs/' . md5($_REQUEST['log']) . '.txt', 'entry');
unlink('/var/app/tmp/' . (int) $_GET['tmp'] . '.tmp');
$safe = preg_replace('/[^A-Za-z0-9_.-]/', '', $_POST['dest']);
rename('/var/app/tmp/a.txt', '/var/app/archive/' . $safe);
copy('/var/app/in.bin', '/var/app/backup/copy.bin');
mkdir('/var/app/reports/' . sha1($_POST['folder']));
$items = scandir('/var/app/static');
// Only existence checks and includes are out of scope for this rule.
if (file_exists('/var/app/docs/' . $_GET['probe'])) {
    echo 'found';
}
$pdf = new FPDF();
$pdf->Output('/var/app/pdf/' . intval($_GET['id']) . '.pdf', 'F');
$pdf->Output('I', 'doc.pdf');
$input = file_get_contents('php://input');
