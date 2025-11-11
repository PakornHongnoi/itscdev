<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
</head>
<body>
  <p>test</p>

  <x-card color="red">
      <x-slot:title name='title'>Card title 1</x-slot:title>
        My Content Here!!
      <x-slot:footer name='footer'>Card footer 1</x-slot:footer>
  </x-card>

  <x-home />

</body>
</html>