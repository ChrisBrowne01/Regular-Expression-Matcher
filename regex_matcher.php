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
  
    <?php
    // Check if the form was submitted via POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      // Declare variables
      $text = $_POST['text'] ?? '';
      $regex = $_POST['regex'] ?? '';
      $modifiers = implode('', $_POST['modifiers'] ?? []);
      
      // Check if the Regular Expression is empty
      if (empty($regex)) {
        echo "<div class='mt-6 p-4 bg-red-100 text-red-700 border border-red-200 rounded-md'>Please enter a regular expression.</div>";
      } else {
        // Join modifier with the regular expression
        $pattern = '/' . trim($regex, '/') . '/' . $modifier;
        // Array to store matches
        $matches = [];
        /**
         * Use preg_match_all() to find all matches of the regular expression in the sample text
         * @param symbol @ The @ symbol prepends to suppress PHP warnings, which allows for custom error handling.
         * @param string $pattern The regular expression and modifier.
         * @param string $text The sample text to use.
         * @param array $matches The array to store matches found.
         * @param flags PREG_OFFSET_CAPTURE The flag to enable captures of the matched text, as well as, its character position within the original string.
         */
        $success = @preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE);

        echo "<div class='mt-6 p-6 bg-gray-50 rounded-lg shadow-inner'>";
        echo "<h2 class='text-xl font-semibold mb-4 text-gray-800'>Results</h2>";

        if ($success === false) {
          echo "<div class='p-4 bg-red-100 text-red-700 border border-red-200 rounded-md'>Error: Invalid regular expression. Please check your syntax.</div>";
        } else {
          // Display the number of matches found
          $total_matches = count($matches[0]);
          echo "<p class='text-lg font-bold'>Number of Matches Found: <span class='text-indigo-600'>$total_matches</span></p>";
          
          // Display the list of matches if any
          if ($total_matches > 0) {
            echo "<h3 class='text-lg font-semibold mt-4 text-gray-800'>List of Matches:</h3>";
            echo "<ul class='list-disc list-inside space-y-1 mt-2 text-gray-700'>";
            // Loop through each match and display its text and position
            foreach ($matches[0] as $match) {
              $match_text = htmlspecialchars($match[0]);
              $match_pos = $match[1];
              echo "<li>Match: '<strong>{$match_text}</strong>' at position: {$match_pos}</li>";
            }
            echo "</ul>";
          } else {
            echo "<p class='mt-4 text-gray-700'>No matches found.</p>";
          }
        }
        echo "</div>";
      }
    }
    ?>

    <hr class="my-8 border-gray-300">

        <!-- Display explanations for common regex patterns. -->
        <div class="mt-8">
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">Common Regex Patterns & Modifiers</h2>
            <div class="space-y-6 text-gray-700">
                <div>
                    <h3 class="text-xl font-medium text-gray-800">Common Patterns</h3>
                    <ul class="list-disc list-inside space-y-2 mt-2">
                        <li><strong>`.`</strong> - Matches any character (except newline).</li>
                        <li><strong>`[abc]`</strong> - Matches one of the characters inside the brackets (a, b, or c).</li>
                        <li><strong>`[0-9]`</strong> - Matches any digit from 0 to 9.</li>
                        <li><strong>`\d`</strong> - Matches any digit (shorthand for `[0-9]`).</li>
                        <li><strong>`\w`</strong> - Matches any word character (alphanumeric and underscore).</li>
                        <li><strong>`\s`</strong> - Matches any whitespace character (space, tab, newline).</li>
                        <li><strong>`*`</strong> - Matches the preceding item 0 or more times.</li>
                        <li><strong>`+`</strong> - Matches the preceding item 1 or more times.</li>
                        <li><strong>`?`</strong> - Matches the preceding item 0 or 1 time.</li>
                        <li><strong>`^`</strong> - Matches the beginning of the string.</li>
                        <li><strong>`$`</strong> - Matches the end of the string.</li>
                    </ul>
                </div>
                
                <!-- Display explanations for modifiers. -->
                <div>
                    <h3 class="text-xl font-medium text-gray-800">Modifiers</h3>
                    <ul class="list-disc list-inside space-y-2 mt-2">
                        <li><strong>`i` (Case-insensitive):</strong> The pattern will match regardless of case. For example, `/apple/i` will match "Apple", "apple", and "APPLE".</li>
                        <li><strong>`m` (Multiline):</strong> Changes the behavior of `^` and `$` to match the start and end of each line, not just the start and end of the entire string.</li>
                        <li><strong>`s` (Dotall):</strong> Allows the dot (`.`) to match all characters, including newline characters (`\n`). Without this, `.` does not match newlines.</li>
                        <li><strong>`u` (Unicode):</strong> Treats the pattern as UTF-8. This is important for matching non-ASCII characters correctly.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

  </body>
</html>