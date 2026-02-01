<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <link rel='stylesheet' href='style.css'>
    <title>Recipe Sharing App</title>
</head>
<body>
    <h1>Share Your Recipe</h1>
    
    <?php
    // Specify the directory and file name
    $directory = 'recipes';
    $fileName = 'recipes.json';
    $filePath = $directory . '/' . $fileName;

    // Check if the directory exists, if not, create it
    if (!is_dir($directory)) {
        if (mkdir($directory, 0755, true)) {
            echo "Directory '$directory' created successfully.<br>";
        } else {
            die("Failed to create directory '$directory'.<br>");
        }
    }

    // Sample data to write to the JSON file
    $data = [
        [
            'title' => 'Spaghetti Carbonara',
            'ingredients' => ['spaghetti', 'eggs', 'parmesan cheese', 'pancetta', 'black pepper'],
            'instructions' => 'Cook spaghetti. In a bowl, mix eggs and cheese. Fry pancetta. Combine all with pepper.'
        ],
        [
            'title' => 'Chicken Curry',
            'ingredients' => ['chicken', 'curry powder', 'coconut milk', 'onions', 'garlic'],
            'instructions' => 'Fry onions and garlic. Add chicken and curry powder. Pour in coconut milk and simmer.'
        ]
    ];

    // Convert the data to JSON format
    $jsonData = json_encode($data, JSON_PRETTY_PRINT);

    // Write the JSON data to the file
    if (file_put_contents($filePath, $jsonData) !== false) {
        echo "Data successfully written to '$filePath'.<br>";
    } else {
        echo "Failed to write data to '$filePath'.<br>";
    }

    <form action='' method='post' enctype='multipart/form-data'>
        <input type='text' name='title' placeholder='Recipe Title' required>
        <textarea name='ingredients' placeholder='Ingredients' required></textarea>
        <textarea name='instructions' placeholder='Instructions' required></textarea>
        <input type='file' name='image'>
        <button type='submit'>Submit Recipe</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $title = $_POST['title'];
        $ingredients = $_POST['ingredients'];
        $instructions = $_POST['instructions'];
        $image = $_FILES['image']['name'];

        // Move uploaded image to the uploads directory
        if ($image) {
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . basename($image));
        }

        // Save recipe data to a JSON file
        $recipeData = [
            'title' => $title,
            'ingredients' => $ingredients,
            'instructions' => $instructions,
            'image' => $image
        ];
        $jsonData = json_encode($recipeData) . PHP_EOL;
        file_put_contents('recipes/recipes.json', $jsonData, FILE_APPEND);


        echo "<h2>Recipe Submitted!</h2>";
        echo "<h3>$title</h3>";
        echo "<p><strong>Ingredients:</strong> $ingredients</p>";
        echo "<p><strong>Instructions:</strong> $instructions</p>";
        if ($image) {
            echo "<p><strong>Image:</strong> $image</p>";
        }
    }
    ?>
</body>
</html>
