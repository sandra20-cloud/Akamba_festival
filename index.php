<?php
require 'includes/db.php';
require 'includes/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-center mb-12 text-green-800">Kamba Festival Booking System</h1>

    <?php if (isset($_GET['msg'])): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 mx-auto max-w-4xl">
            <?= htmlspecialchars($_GET['msg']) ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php
        $stmt = $pdo->query("SELECT * FROM events ORDER BY date ASC");
        if ($stmt->rowCount() === 0) {
            echo '<p class="text-center col-span-3 text-gray-600">No events available at the moment.</p>';
        }
        while ($event = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition duration-300">
                <img src="<?= htmlspecialchars($event['image']) ?>" 
                     alt="<?= htmlspecialchars($event['title']) ?>" 
                     class="w-full h-56 object-cover">
                <div class="p-6">
                    <h2 class="text-2xl font-semibold mb-3 text-gray-800">
                        <?= htmlspecialchars($event['title']) ?>
                    </h2>
                    <p class="text-gray-600 mb-4 line-clamp-3">
                        <?= htmlspecialchars($event['description']) ?>
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold text-green-700">
                            KSh <?= number_format($event['price'], 0) ?>
                        </span>
                        <a href="book.php?id=<?= $event['id'] ?>" 
                           class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                            Book Now
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php require 'includes/footer.php'; ?>