<?php include "header.php"?>

<div class="container">
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">

<?php 
$img = [
"https://pic.rutubelist.ru/video/2025-05-13/74/d9/74d93be977c47de05a1aec65972649c7.jpg?width=500",
"https://pic.rutubelist.ru/video/2025-12-06/9d/23/9d2377f112f3034f4da5e9e05ed7417d.jpg?width=500",
"https://pic.rutubelist.ru/video/f5/c9/f5c915cf2f7289939102bc3e289bc5e8.jpg?width=500",
];
$name = [
"Фильм Minecraft в кино (Майнкрафт в кино) / A Minecraft Movie",
"Пять ночей с Фредди 2 (2025) / Five Nights at Freddy's 2",
"Человек-паук: Паутина вселенных | Spider-Man: Across the Spider-Verse (2023)",
];
$film = [
"e6a826993029f1943ebe463297085548",
"1b330482d97b9564bb4af39f6d374b2e",
"a5540b4d2b687a6c101dcfa4e59b7599",
];
for($i=0;$i<count($film);$i++){
echo "
<div class='col'>
          <div class='card shadow-sm'>
          <img src='$img[$i]' class='bd-placeholder-img card-img-top' width='100%' height='225' xmlns='http://www.w3.org/2000/svg' role='img' aria-label='Placeholder: Thumbnail' preserveAspectRatio='xMidYMid slice' focusable='false'><title>Placeholder</title><rect width='100%' height='100%' fill='#55595c'></rect><text x='50%' y='50%' fill='#eceeef' dy='.3em'>
          $name[$i]</text></svg>
            <div class='card-body'>
              <p class='card-text'>
                Хороший фильм ✨✨✨✨✨
              </p>
              <div class='d-flex justify-content-between align-items-center'>
                
              </div>
            </div>
          </div>
        </div>
";
};

?>

</div>
</div>

<?php include "footer.php"?>