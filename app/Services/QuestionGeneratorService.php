<?php

namespace App\Services;

class QuestionGeneratorService
{
    /**
     * Generate a random arithmetic question with 4 options.
     * 
     * @return array
     */
    public function generateQuestion(string $difficulty = 'medium'): array
    {
        $operations = ['+', '-', '×'];
        $operation = $operations[array_rand($operations)];
        
        switch ($difficulty) {
            case 'easy':
                $rangeMin = 1;
                $rangeMax = 20;
                $multMin = 2;
                $multMax = 9;
                break;
            case 'hard':
                $rangeMin = 50;
                $rangeMax = 200;
                $multMin = 10;
                $multMax = 20;
                break;
            default: // medium
                $rangeMin = 1;
                $rangeMax = 50;
                $multMin = 2;
                $multMax = 12;
        }

        // Generate numbers based on operation
        switch ($operation) {
            case '+':
                $num1 = rand($rangeMin, $rangeMax);
                $num2 = rand($rangeMin, $rangeMax);
                $correctAnswer = $num1 + $num2;
                $questionText = "What is {$num1} + {$num2}?";
                break;
                
            case '-':
                $num1 = rand($rangeMin + 10, $rangeMax + 10); // Ensure positive result
                $num2 = rand($rangeMin, $num1 - 1);
                $correctAnswer = $num1 - $num2;
                $questionText = "What is {$num1} - {$num2}?";
                break;
                
            case '×':
                $num1 = rand($multMin, $multMax);
                $num2 = rand($multMin, $multMax);
                $correctAnswer = $num1 * $num2;
                $questionText = "What is {$num1} × {$num2}?";
                break;
                
            default:
                $correctAnswer = 0;
                $questionText = '';
        }
        
        // Generate 4 unique options including the correct answer
        $options = [$correctAnswer];
        
        // Generate 3 wrong answers
        while (count($options) < 4) {
            $offset = rand(-10, 10);
            if ($offset === 0) continue;
            
            $wrongAnswer = $correctAnswer + $offset;
            if ($wrongAnswer > 0 && !in_array($wrongAnswer, $options)) {
                $options[] = $wrongAnswer;
            }
        }
        
        // Shuffle options
        shuffle($options);
        
        // Find correct answer position
        $correctPosition = array_search($correctAnswer, $options);
        $correctLetter = ['A', 'B', 'C', 'D'][$correctPosition];
        
        return [
            'question_text' => $questionText,
            'option_a' => (string) $options[0],
            'option_b' => (string) $options[1],
            'option_c' => (string) $options[2],
            'option_d' => (string) $options[3],
            'correct_answer' => $correctLetter,
            'difficulty_level' => $difficulty,
            'category_id' => 1, // Mathematics category
        ];
    }
}
