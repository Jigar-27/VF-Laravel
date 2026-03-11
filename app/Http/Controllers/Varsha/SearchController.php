<?php

namespace App\Http\Controllers\Varsha;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');
        $isAjax = $request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest';
        
        if (empty($query)) {
            if ($isAjax) {
                return response()->json([]);
            }
            return redirect()->route('varsha.dashboard');
        }

        $sessionRole = (int) $request->session()->get('varsha_role');
        $modules = config('varsha.modules', []);
        
        $results = [];

        // 1. Search Users
        $usersQuery = DB::table('user')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('mobile_no', 'like', "%{$query}%")
            ->limit(20)
            ->get();

        foreach ($usersQuery as $user) {
            $userModule = null;
            $userModuleKey = null;
            
            foreach ($modules as $key => $module) {
                if ($module['role'] == $user->role) {
                    $userModule = $module;
                    $userModuleKey = $key;
                    break;
                }
            }

            if ($userModuleKey && (in_array($sessionRole, [1, 6]) || $sessionRole === (int) $userModule['role'])) {
                $results[] = [
                    'group' => 'Users (' . $userModule['label'] . ')',
                    'type' => 'User',
                    'title' => $user->name,
                    'subtitle' => $user->mobile_no,
                    'url' => route('varsha.modules.records', ['module' => $userModuleKey, 'userId' => $user->u_id])
                ];
            }
        }

        // 2. Search specific module records if user has access
        foreach ($modules as $key => $module) {
            if (!in_array($sessionRole, [1, 6]) && $sessionRole !== (int) $module['role']) {
                continue;
            }

            // Search ALL fields in module
            $searchableFields = $module['fields'];

            if (empty($searchableFields)) {
                continue;
            }

            $dbQuery = DB::table($module['record_table']);
            
            $dbQuery->where(function($q) use ($searchableFields, $query) {
                foreach ($searchableFields as $index => $field) {
                    if ($index === 0) {
                        $q->where($field['name'], 'like', "%{$query}%");
                    } else {
                        $q->orWhere($field['name'], 'like', "%{$query}%");
                    }
                }
            });
            
            // Join with user table to get the owner's name
            $records = $dbQuery
                ->join('user', $module['record_table'].'.u_id', '=', 'user.u_id')
                ->select($module['record_table'].'.*', 'user.name')
                ->limit(20)
                ->get();

            foreach ($records as $record) {
                $firstSearchableField = reset($searchableFields)['name'];
                
                $results[] = [
                    'group' => 'Records (' . $module['label'] . ')',
                    'type' => 'Record',
                    'title' => (string) $record->{$firstSearchableField},
                    'subtitle' => 'Owner: ' . $record->name,
                    'url' => route('varsha.modules.records', ['module' => $key, 'userId' => $record->u_id])
                ];
            }
        }

        if ($isAjax) {
            return response()->json($results);
        }

        return view('varsha.search-results', [
            'results' => collect($results)->groupBy('group'),
            'query' => $query
        ]);
    }
}
