<?php
$books = [];
for ($i = 1; $i <= 100; $i++) {
    $books[] = ["Sách số $i", "Nội dung sách số $i"];
}

$perPage = 10;
$totalPages = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$page = min($page, $totalPages);

$start = ($page - 1) * $perPage;
$currentBooks = array_slice($books, $start, $perPage);
?>
<?php
echo "<!DOCTYPE html>"
?>
<html>
<head>
<meta charset="UTF-8">
<title>Bài 2 - 100 Sách</title>
<style>
table{border-collapse:collapse;width:80%;margin:auto}th,td{border:1px solid #000;padding:8px}
.pagination{text-align:center;margin-top:10px} 
.pagination a{padding:5px 10px;border:1px solid #000;margin:0 2px;text-decoration:none}
.active{background:#000;color:#fff}
</style>
</head>
<body>
<table>
<tr><th>STT</th><th>Tên sách</th><th>Nội dung</th></tr>
<?php foreach($currentBooks as $i=>$b): ?>
<tr>
<td><?= $start + $i + 1 ?></td>
<td><?= $b[0] ?></td>
<td><?= $b[1] ?></td>
</tr>
<?php endforeach; ?>
</table>

<div class="pagination">
<?php for($i=1;$i<=$totalPages;$i++): ?>
<a href="?page=<?= $i ?>" class="<?= $i==$page?'active':'' ?>"><?= $i ?></a>
<?php endfor; ?>
</div>
</body>
</html>
