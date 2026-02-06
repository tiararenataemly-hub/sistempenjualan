<<<<<<< HEAD
<?php
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login
header("Location: index.php?pesan=logout");
=======
<?php
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login
header("Location: index.php?pesan=logout");
>>>>>>> a43ce5d27de7b1080f230c54956b3895962d0487
exit();