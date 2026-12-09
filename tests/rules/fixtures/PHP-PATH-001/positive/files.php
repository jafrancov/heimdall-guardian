<?php
// Request data used as a file path.
$name = $_GET['file'];
$content = file_get_contents('/var/app/docs/' . $name);
readfile($_GET['download']);
$fh = fopen("/var/app/uploads/" . $_POST['target'], 'w');
file_put_contents('/var/app/logs/' . $_REQUEST['log'] . '.txt', 'entry');
unlink('/var/app/tmp/' . $_GET['tmp']);
rename('/var/app/tmp/a.txt', '/var/app/archive/' . $_POST['dest']);
copy($_GET['src'], '/var/app/backup/copy.bin');
mkdir('/var/app/reports/' . $_POST['folder']);
$items = scandir($_GET['dir']);
$lines = file($_COOKIE['list']);
$pdf = new FPDF();
$pdf->Output('/var/app/pdf/' . $_GET['id'] . '.pdf', 'F');
$spl = new SplFileObject('/var/app/data/' . $_GET['data']);
$h = getallheaders();
$body = file_get_contents('/var/app/templates/' . $h['X-Template']);
