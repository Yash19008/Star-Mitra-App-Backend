<?php

namespace App\Services;

class SearchSortService
{
    public function search($query, $tableColumns = [], $search = [], $operation = 'LIKE') {
		if(!empty($search) && !empty($tableColumns)) {
			foreach($search as $key=>$searchvalue) {
                if ($searchvalue != '') {
                    if (strtoupper($operation) == 'LIKE') {
                        $query =  $query->where($tableColumns[$key], $operation, '%'.$searchvalue.'%');
                    } else {
                        $query =  $query->where($tableColumns[$key], $operation, $searchvalue);
                    }
                }
			}
		}
        return $query;
    }

    public function sort($query, $tableColumns = [], $sort = [], $defaultSortCol = 'name', $defaultSortType = 'ASC')
    {
		if(!empty($sort) && !empty($tableColumns)) {
			$query = $query->orderBy($tableColumns[key($sort)], $sort[key($sort)]);
		} else {
			$query = $query->orderBy($defaultSortCol, $defaultSortType);
        }
		return $query;       
    }
}