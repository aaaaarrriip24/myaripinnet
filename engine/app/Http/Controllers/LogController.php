<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\MikrotikLog;
use App\Models\NotificationLog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function mikrotik(Request $request)
    {
        return $this->paginated(
            MikrotikLog::with(['router:id,name', 'customer:id,name'])->latest()->paginate($this->perPage($request))
        );
    }

    public function notifications(Request $request)
    {
        return $this->paginated(
            NotificationLog::with('customer:id,name')->latest()->paginate($this->perPage($request))
        );
    }

    public function activities(Request $request)
    {
        return $this->paginated(
            ActivityLog::with('user:id,name')->latest()->paginate($this->perPage($request))
        );
    }
}
