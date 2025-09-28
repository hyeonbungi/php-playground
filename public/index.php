<?php

/**
 * 간단한 PHP 스크립트
 * F5로 디버깅, Ctrl+F5로 실행
 */

// 에러 표시
ini_set('display_errors', 1);
error_reporting(E_ALL);

$message = "Hello, world!";
$name = "PHP";
$version = PHP_VERSION;

?>
<!DOCTYPE html>
<html lang="ko">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP 연습</title>
</head>

<body>
  <h1><?= $message ?></h1>
  <p>언어: <?= $name ?></p>
  <p>버전: <?= $version ?></p>

  <?php
  // 여기에 추가 코드를 작성해보세요!

  ?>
</body>

</html>