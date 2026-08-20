<?php

namespace Database\Seeders;

use App\Models\CourtCase;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class CaseSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'title' => 'G4S Security Services (M) Sdn Bhd v. R. Suresh',
                'case_no' => 'IC/12/2023',
                'court' => 'Industrial Court Kuala Lumpur',
                'award_date' => '2023-01-12',
                'industry' => 'Security Services',
                'employment_type' => 'Permanent',
                'outcome' => 'Dismissal upheld',
                'summary' => 'Dismissal upheld for misconduct involving dishonesty and breach of trust. The court held that the employer had conducted a fair inquiry and the punishment was not excessive.',
                'topics' => ['Misconduct', 'Dismissal'],
            ],
            [
                'title' => 'Telekom Malaysia Berhad v. Muhammad Faiz Bin Azmi',
                'case_no' => 'IC/45/2021',
                'court' => 'Industrial Court Kuala Lumpur',
                'award_date' => '2021-09-07',
                'industry' => 'Telecommunications',
                'employment_type' => 'Permanent',
                'outcome' => 'Dismissal upheld',
                'summary' => 'Employee found guilty of dishonesty in making fraudulent claims. Dismissal was held to be fair and just.',
                'topics' => ['Misconduct', 'Dismissal'],
            ],
            [
                'title' => 'Petronas Carigali Sdn Bhd v. Mohd Rizal Bin Hashim',
                'case_no' => 'IC/78/2021',
                'court' => 'Industrial Court Kuala Lumpur',
                'award_date' => '2021-03-22',
                'industry' => 'Oil & Gas',
                'employment_type' => 'Permanent',
                'outcome' => 'Dismissal set aside',
                'summary' => 'Misappropriation of company property and dishonesty constitutes serious misconduct warranting dismissal, but procedural unfairness led to the award being set aside.',
                'topics' => ['Misconduct', 'Domestic Inquiry'],
            ],
        ];

        foreach ($samples as $data) {
            $topicNames = $data['topics'];
            unset($data['topics']);

            $case = CourtCase::updateOrCreate(['title' => $data['title']], $data);

            $topicIds = Topic::whereIn('title', $topicNames)->pluck('id');
            $case->topics()->sync($topicIds);
        }
    }
}
