<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CsvImport extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function import_all()
    {
        // List of Sales Return CSV files
        $files = [
            'C:/Users/ankus/Desktop/gmb/GMB Enterprises/Sales Return Report 79-80.csv',
            'C:/Users/ankus/Desktop/gmb/GMB Enterprises/Sales Return Report 80-81.csv',
            'C:/Users/ankus/Desktop/gmb/GMB Enterprises/Sales Return Report 81-82.csv',
            'C:/Users/ankus/Desktop/gmb/GMB Enterprises/Sales Return Report 82-83.csv'
        ];

        foreach ($files as $file) {
            $table = $this->generate_table_name($file);
            $this->create_table($table);
            $this->import_csv($table, $file);
        }

        echo "All Sales Return CSVs imported successfully!";
    }

    private function generate_table_name($file)
    {
        $name = pathinfo($file, PATHINFO_FILENAME);
        $name = preg_replace('/[^a-zA-Z0-9]/', '_', $name);
        return $name;
    }

    private function create_table($table)
    {
        $sql = "CREATE TABLE IF NOT EXISTS `$table` (
            id INT AUTO_INCREMENT PRIMARY KEY,
            date_bs DATE,
            bill_no VARCHAR(50),
            customer_name VARCHAR(255),
            customer_pan VARCHAR(50),
            item VARCHAR(255),
            quantity DECIMAL(15,2),
            unit VARCHAR(50),
            subtotal DECIMAL(18,2),
            non_taxable DECIMAL(18,2),
            taxable DECIMAL(18,2),
            vat DECIMAL(18,2)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";

        $this->db->query($sql);
    }

    private function import_csv($table, $file)
    {
        if (!file_exists($file)) {
            echo "File not found: $file\n";
            return;
        }

        if (($handle = fopen($file, "r")) !== FALSE) {
            $header = fgetcsv($handle); // skip header
            $batch = [];
            $batch_size = 500;

            while (($row = fgetcsv($handle)) !== FALSE) {
                $bill_no = $row[1];

                // Skip if bill already exists
                $exists = $this->db->where('bill_no', $bill_no)->get($table)->num_rows();
                if ($exists) continue;

                $data = [
                    'date_bs' => $this->convert_date($row[0]),
                    'bill_no' => $bill_no,
                    'customer_name' => $row[2] ?? '',
                    'customer_pan' => $row[3] ?? '',
                    'item' => $row[4] ?? '',
                    'quantity' => str_replace(',', '', $row[5]),
                    'unit' => $row[6] ?? '',
                    'subtotal' => str_replace(',', '', $row[7]),
                    'non_taxable' => str_replace(',', '', $row[8] ?? 0),
                    'taxable' => str_replace(',', '', $row[9] ?? 0),
                    'vat' => str_replace(',', '', $row[10] ?? 0),
                ];

                $batch[] = $data;

                if (count($batch) >= $batch_size) {
                    $this->db->insert_batch($table, $batch);
                    $batch = [];
                }
            }

            // Insert remaining rows
            if (!empty($batch)) {
                $this->db->insert_batch($table, $batch);
            }

            fclose($handle);
        }
    }

    private function convert_date($date)
    {
        // Converts Nepali-style dates (4/4/2079) to MySQL DATE (YYYY-MM-DD)
        $parts = explode('/', $date);
        if (count($parts) === 3) {
            return "{$parts[2]}-{$parts[0]}-{$parts[1]}"; // YYYY-MM-DD
        }
        return null;
    }
}
