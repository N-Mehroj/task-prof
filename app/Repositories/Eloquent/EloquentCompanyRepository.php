<?php

namespace App\Repositories\Eloquent;

use App\Models\Company;
use App\Repositories\Contracts\CompanyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentCompanyRepository implements CompanyRepositoryInterface
{
    public function all(): Collection
    {
        return Company::all();
    }

    public function find(int $id): ?Company
    {
        return Company::find($id);
    }

    public function create(array $data): Company
    {
        return Company::create($data);
    }

    public function update(int $id, array $data): ?Company
    {
        $company = Company::find($id);
        if ($company) {
            $company->update($data);
        }
        return $company;
    }

    public function delete(int $id): bool
    {
        $company = Company::find($id);
        if ($company) {
            return $company->delete();
        }
        return false;
    }
}
