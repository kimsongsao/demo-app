<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender = $this->faker->randomElement(['Male', 'Female']);
        $male = ['John', 'Michael', 'David', 'James', 'Robert', 'William', 'Joseph', 'Charles', 'Thomas', 'Daniel'];
        $female = ['Alice', 'Emily', 'Sarah', 'Jessica', 'Amanda', 'Stephanie', 'Jennifer', 'Michelle', 'Lisa', 'Laura'];

        if ($gender === 'Male') {
            $name = $this->faker->randomElement($male);
        } else {
            $name = $this->faker->randomElement($female);
        }

        return [
            'name' => $name . ' ' . $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(), 
            'gender' => $gender,
            'dob' => $this->faker->date('Y-m-d', '-18 years'),
        ];
    }
}
