<?php 
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Legendary Cricketers Hub</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="text-center">
    <div class="container">
        <!-- Navigation -->
        <?php include 'nav.php'; ?>

        <!-- Hero Section -->
        <div class="mt-4">
            <img src="images/cover_page.png" alt="Cricket Legends" class="hero-image">
        </div>

        <!-- Welcome Message -->
        <h1>Welcome to Legendary Cricketers Hub!</h1>
        
        <?php if (isset($_COOKIE['last_login'])): ?>
        <p class="text-muted">Your last login was on: <?= htmlspecialchars($_COOKIE['last_login']); ?></p>
        <?php endif; ?>

        <p class="lead">Explore the achievements of cricket legends. Use the links above to navigate the site.</p>

        <!-- Footer Section -->
        <footer class="mt-5">
            <p>&copy; <?= date('Y'); ?> Legendary Cricketers Hub. All Rights Reserved.</p>
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<script>
const tbody = document.querySelector('#cricketersTable tbody');
const searchBox = document.getElementById('searchBox');

function loadCricketers(query = '') {
    fetch('ajax_search.php?query=' + encodeURIComponent(query))
        .then(res => res.json())
        .then(data => {
            tbody.innerHTML = '';
            if(data.length === 0){
                tbody.innerHTML = '<tr><td colspan="8">No cricketers found</td></tr>';
                return;
            }
            data.forEach(c => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${c.id}</td>
                    <td>${c.name}</td>
                    <td>${c.role}</td>
                    <td>${c.matches_played}</td>
                    <td>${c.strike_rate}</td>
                    <td>${c.team}</td>
                    <td>${c.notable_achievements}</td>
                    <td><img src="${c.image}" alt="${c.name}" style="max-width:100px; height:auto; border-radius:5px;"></td>
                `;
                tbody.appendChild(row);
            });
        });
}

// Initial load
loadCricketers();

// Live search
searchBox.addEventListener('keyup', () => loadCricketers(searchBox.value));
</script>


</body>
</html>
