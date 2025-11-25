<?php

namespace App\Services;

use App\Models\StudyYear;
use App\Repositories\StudyYearRepository;
use Illuminate\Database\Eloquent\Collection;

class StudyYearService extends BaseService
{
    protected StudyYearRepository $studyYearRepository;

    public function __construct(StudyYearRepository $studyYearRepository)
    {
        parent::__construct($studyYearRepository);
        $this->studyYearRepository = $studyYearRepository;
    }

    /**
     * Get all active study years
     */
    public function getActiveStudyYears(): Collection
    {
        return $this->studyYearRepository->getActive();
    }

    /**
     * Create new study year
     */
    public function createStudyYear(array $data): StudyYear
    {
        $validatedData = $this->validateStudyYearData($data);
        return $this->studyYearRepository->create($validatedData);
    }

    /**
     * Update study year
     */
    public function updateStudyYear(int $id, array $data): StudyYear
    {
        $studyYear = $this->getStudyYearById($id);
        $validatedData = $this->validateStudyYearData($data, $studyYear);

        $this->studyYearRepository->update($id, $validatedData);
        return $this->studyYearRepository->find($id);
    }

    /**
     * Get study year by ID with validation
     */
    public function getStudyYearById(int $id): StudyYear
    {
        $studyYear = $this->studyYearRepository->find($id);

        if (!$studyYear) {
            throw new \Exception('Study year not found');
        }

        return $studyYear;
    }

    /**
     * Validate study year data
     */
    protected function validateStudyYearData(array $data, ?StudyYear $studyYear = null): array
    {
        $rules = [
            'name' => 'required|string|max:255|unique:study_years,name' . ($studyYear ? ','.$studyYear->id : ''),
            'description' => 'nullable|string',
        ];

        $validator = validator($data, $rules);

        if ($validator->fails()) {
            throw new \InvalidArgumentException('Validation failed: ' . $validator->errors()->first());
        }

        return $data;
    }
}