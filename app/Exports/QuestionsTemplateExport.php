<?php

namespace App\Exports;

class QuestionsTemplateExport
{
    /**
     * Generate CSV template content.
     */
    public function generate()
    {
        $headers = ['question_text', 'option_a', 'option_b', 'option_c', 'option_d', 'option_e', 'correct_answer'];
        $examples = [
            ['Contoh: Apa ibu kota Indonesia?', 'Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Yogyakarta', 'A'],
            ['Contoh: 2 + 2 = ?', '3', '4', '5', '6', '', 'B'],
        ];

        $output = fopen('php://temp', 'r+');
        fputcsv($output, $headers);
        foreach ($examples as $example) {
            fputcsv($output, $example);
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }
}
