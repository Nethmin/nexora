<?php
include "config/db.php";

$search = trim($_GET["search"] ?? "");
$category = trim($_GET["category"] ?? "");

// Build query
$query = "SELECT * FROM resources WHERE 1=1";
$params = [];

if ($search !== "") {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category !== "") {
    $query .= " AND category = ?";
    $params[] = $category;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$filteredResources = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="content-introduction">
    <div>
        <h1>NEXORA Resource Hub</h1>
        <p>Find, request, donate and lend useful academic resources. By sharing materials, we can support each other and reduce financial burdens.</p>
        <div style="margin-top: 20px;">
            <a href="student/resource_donate" class="btn-submit" style="padding: 10px 25px; text-decoration: none; color: black; display: inline-block; text-align: center;">Donate a Resource</a>
            <a href="student/resource_lend" class="btn-submit" style="padding: 10px 25px; text-decoration: none; color: black; display: inline-block; text-align: center; margin-left: 10px;">Lend a Resource</a>
        </div>
    </div>
</section>

<section class="content">
    <div style="width: 100%;">
        <h1>Available Resources</h1>
        <form method="GET" action="student/resources" style="display: flex; gap: 10px; margin: 20px 0; align-items: center; flex-wrap: wrap;">
            <input type="text" name="search" placeholder="Search for a resource" value="<?php echo htmlspecialchars($search); ?>" style="flex: 1; min-width: 200px; padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
            <select name="category" style="padding: 10px; border-radius: 5px; border: 1px solid #ccc; min-width: 150px;">
                <option value="">All Categories</option>
                <option value="Books" <?php echo $category === "Books" ? "selected" : ""; ?>>Books</option>
                <option value="Calculators" <?php echo $category === "Calculators" ? "selected" : ""; ?>>Calculators</option>
                <option value="Electronics" <?php echo $category === "Electronics" ? "selected" : ""; ?>>Electronics</option>
                <option value="Equipment" <?php echo $category === "Equipment" ? "selected" : ""; ?>>Equipment</option>
                <option value="Stationery" <?php echo $category === "Stationery" ? "selected" : ""; ?>>Stationery</option>
            </select>
            <button type="submit" class="btn-submit" style="height: auto; padding: 10px 25px;">Search</button>
        </form>

        <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: flex-start; width: 100%;">
            <?php foreach ($filteredResources as $resource): ?>
                <div style="background-color: #f7f7f7; padding: 25px 20px; border-radius: 10px; width: 31%; min-width: 250px; text-align: center; border: 1px solid #e0e0e0; box-shadow: 0 4px 6px rgba(0,0,0,0.05); display: flex; flex-direction: column;">
                    <div style="font-size: 45px; margin-bottom: 15px;"><?php echo $resource['icon']; ?></div>
                    <h3 style="font-size: 1.1rem; margin-bottom: 5px;"><?php echo htmlspecialchars($resource["name"]); ?></h3>
                    <p style="color: #9c7c52; font-weight: bold; font-size: 13px; margin-bottom: 10px; text-transform: uppercase;"><?php echo htmlspecialchars($resource["category"]); ?></p>
                    <p style="font-size: 14px; color: #555; margin-bottom: 15px; flex-grow: 1;"><?php echo htmlspecialchars($resource["description"]); ?></p>
                    
                    <p style="font-weight: 600; margin-bottom: 20px; color: <?php echo $resource['quantity'] > 0 ? '#2e7d32' : '#d32f2f'; ?>;">
                        <?php echo $resource['quantity'] > 0 ? "Available: " . $resource['quantity'] : "Out of Stock"; ?>
                    </p>
                    
                    <?php if ($resource['quantity'] > 0): ?>
                        <a href="student/resource_request?id=<?php echo $resource['id']; ?>&resource=<?php echo urlencode($resource['name']); ?>" class="btn-submit" style="display: block; width: 100%; text-decoration: none; color: black; box-sizing: border-box;">Request</a>
                    <?php else: ?>
                        <span style="display: block; width: 100%; padding: 10px 0; background-color: #e0e0e0; color: #757575; border-radius: 40px; font-weight: 600; box-sizing: border-box;">Unavailable</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            
            <?php if (empty($filteredResources)): ?>
                <div style="width: 100%; text-align: center; padding: 40px 0;">
                    <h3 style="color: #555;">No resources found.</h3>
                    <p style="color: #777;">Try adjusting your search or category filter.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
