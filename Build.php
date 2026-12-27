<?php

/**
 * Rebuilds the types table in the README file and creates a typescript file
 *
 * Reads a spec.json file and creates a new types table.
 * Leaves the remainder of the file as-is.
 *
 * @author Code for Recovery <noreply@code4recovery.org>
 *
 * @since 1.0.0
 */

namespace Code4Recovery;

require_once __DIR__ . '/src/Spec.php';

class Build
{
    /**
     * The path to the json file containing spec data.
     * @var string
     */
    private string $specFile = './data/types.json';

    /**
     * Comments marking the start and end of the types table in the readme.
     * @var string
     */
    private string $delimiterTop = '<!-- Types -->';
    private string $delimiterBottom = '<!-- End Types -->';

    /**
     * The path to the readme.md that will be created.
     * @var string
     */
    private string $readmeFile = './README.md';

    /**
     * Languages used in the types table (defined in src/Spec.php)
     * @var array
     */
    private array $languages;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->languages = Spec::getLanguages();
        $this->writeReadme();
        $this->writeTypeScript();
        $this->writePHPObject();
    }

    /**
     * Builds a types table.
     *
     * @return string Markdown for table
     */
    private function createTable(): string
    {
        return implode(PHP_EOL, [
            $this->delimiterTop,
            $this->createTableHeader(),
            $this->createTableRows(),
            $this->delimiterBottom,
        ]);
    }

    /**
     * Creates the table header markup.
     *
     * @return string
     */
    private function createTableHeader(): string
    {
        // Columns
        $headerColumns = array_merge(['Code'], array_values($this->languages));

        // Dashes
        $rows = [$headerColumns, array_fill(0, count($headerColumns), '---')];

        // Build final markup with line breaks
        return implode(PHP_EOL, array_map([$this, 'createTableRow'], $rows));
    }

    /**
     * Creates a table row separated (and surrounded) by pipes.
     *
     * @param array $row
     *
     * @return string
     */
    private function createTableRow($row): string
    {
        return implode('|', array_merge([''], $row, ['']));
    }

    /**
     * Gets the contents of the spec file and creates the table rows markup.
     *
     * @return string
     */
    private function createTableRows(): string
    {
        // Init empty array
        $specRows = [];

        // Get spec data & language codes
        $specJson = json_decode(file_get_contents($this->specFile), true);
        $languages = array_keys($this->languages);

        // Loop through types from spec
        foreach ($specJson as $key => $value) {
            // Begin row output. Empty the $columns array each time.
            $specColumns = ['`' . $key . '`'];

            // Loop through languages
            foreach ($languages as $languageKey) {

                // Add translation to columns
                $specColumns[] = array_key_exists($languageKey, $value) ? $value[$languageKey] : '-';
            }

            // Add empty array values so our row is surrounded by pipes
            $specRows[] = $this->createTableRow($specColumns);
        }
        return implode(PHP_EOL, $specRows);
    }

    /**
     * Get the contents of the readme, replace the types table, and re-write.
     *
     * @return void
     */
    private function writeReadme(): void
    {
        // Get the current readme contents
        $readmeContents = file_get_contents($this->readmeFile);

        // Get the new table content
        $tableContent = $this->createTable();

        // Replace existing table
        $result = preg_replace('#(' . preg_quote($this->delimiterTop) . ')(.*)(' . preg_quote($this->delimiterBottom) . ')#siU', $tableContent, $readmeContents);

        // Write new file
        $readmeHandle = fopen($this->readmeFile, "w") or die("Unable to open file!");
        fwrite($readmeHandle, $result);
        fclose($readmeHandle);
    }

    /**
     * Write the typescript file
     *
     * @return void
     */
    private function writeTypeScript(): void
    {
        file_put_contents('./src/languages.ts', 'export const languages = ' . json_encode(array_keys($this->languages)) . ' as const;');
        $json = file_get_contents($this->specFile);
        file_put_contents('./src/types.ts', 'export const types = ' . $json . ';');
    }

    private function writePHPObject(): void
    {
        // Fetch the JSON file
        $jsonData = file_get_contents($this->specFile);
        if ($jsonData === false) {
            die("Error fetching JSON file.");
        }

        // Decode JSON data
        $dataObject = json_decode($jsonData);
        if ($dataObject === null) {
            die("Error decoding JSON data.");
        }

        // Prepare the PHP content
        $phpContent = "<?php\n\n" . 'return ' . var_export($dataObject, true) . ";\n";

        // Write to types.php in the src directory
        $fileWritten = file_put_contents(__DIR__ . '/src/types.php', $phpContent);

        if ($fileWritten === false) {
            die("Error writing to types.php.");
        }

        echo "types.php successfully written.\n";
    }
}

new Build();
