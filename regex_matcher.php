<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regex Matcher</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
  <div class="container mx-auto p-6 bg-white rounded-lg shadow-md">
    <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Regular Expression Matcher</h1>

    <!-- Implement an HTML form with the following inputs: -->
    <form action="regex_matcher.php" method="post" class="space-y-4">
      
      <!-- A textarea for the user to enter a sample text -->
      <div>
        <label for="text" class="block text-sm font-medium text-gray-700">Sample Text:</label>
        <textarea 
          name="text" 
          id="text" 
          rows="8" 
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2" 
          placeholder="Enter your text here..."
        >
          <?php echo htmlspecialchars($_POST['text'] ?? ''); ?>
        </textarea>
      </div>

      <!-- An input field for the user to enter a regular expression -->
      <div>
        <label for="regex" class="block text-sm font-medium text-gray-700">Regular Expression:</label>
        <input 
          type="text" 
          name="regex" 
          id="regex" 
          value="<?php echo htmlspecialchars($_POST['regex'] ?? ''); ?>" 
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2" 
          placeholder="e.g., /quick/i"
        >
      </div>

      <!-- A checkbox group for the user to select modifiers (i, m, s, u) -->
      <div>
        <label for="modifier" class="block text-sm font-medium text-gray-700">Modifier:</label>
        <div class="flex flex-wrap space-x-4 mt-1">
          <label class="inline-flex items-center">
            <input type="checkbox" name="modifiers[]" id="modifier-i" value="i" <?php echo in_array('i', $_POST['modifiers'] ?? []) ? 'checked' : ''; ?> class="rounded text-indigo-600 focus:ring-indigo-500">
            <span class="ml-2 text-sm text-gray-700">i (Case-insensitive)</span>
          </label>
          <label class="inline-flex items-center">
            <input type="checkbox" name="modifiers[]" id="modifier-m" value="m" <?php echo in_array('m', $_POST['modifiers'] ?? []) ? 'checked' : ''; ?> class="rounded text-indigo-600 focus:ring-indigo-500">
            <span class="ml-2 text-sm text-gray-700">m (Multiline)</span>
          </label>
          <label class="inline-flex items-center">
            <input type="checkbox" name="modifiers[]" id="modifier-s" value="s" <?php echo in_array('s', $_POST['modifiers'] ?? []) ? 'checked' : ''; ?> class="rounded text-indigo-600 focus:ring-indigo-500">
            <span class="ml-2 text-sm text-gray-700">s (Dotall)</span>
          </label>
          <label class="inline-flex items-center">
            <input type="checkbox" name="modifiers[]" id="modifier-u" value="u" <?php echo in_array('u', $_POST['modifiers'] ?? []) ? 'checked' : ''; ?> class="rounded text-indigo-600 focus:ring-indigo-500">
            <span class="ml-2 text-sm text-gray-700">u (Unicode)</span>
          </label>
        </div>
      </div>

      <!-- A submit button -->
      <div>
        <button type="submit" class="w-full py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
          Test Regex
        </button>
      </div>
            
    </form>
  </body>
</html>