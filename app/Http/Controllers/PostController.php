<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use App\Models\User;
use App\Models\views;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PostController extends Controller {
	public function get_my_notes(Request $req){
		$res = $this->dftres;
		$alldata = $req->all();
		$msg = "didnt even get to start";
		$out = null;

		/*
		$passed = $req->validate([
			'condition' => ['required']
		]);
		// */

		// utils
			$update_runlog = function($wot) use (&$res){
				$res['runlog'][] = $wot;
			};
			$update_msg = function($wot,$logit = true) use (&$msg,&$update_runlog){
				$msg = $wot;
				if($logit){
					$update_runlog($wot);
				}
			};
			$_msg = function($w,$l = true) use (&$update_msg){
				$update_msg($w,$l);
			};
			$_rlg = function($w) use (&$update_runlog){
				$update_runlog($w);
			};

		// ops begin
		if($this->ili()){
			$res['success'] = true;
			$msg = "retreiving your notes";
            $user = $this->cur_user();

			$perPage = $req->input('per_page', 10);
			$search = $req->input('search',null);
			$sortBy = $req->input('sort_by', 'created_at');
			$sortDirection = $req->input('sort_direction', 'desc');

			// filters
			$status = $req->input('status',null);
            if($status == null){
                $status = $req->input('privacy_state',null);
            }
			$t_range = $req->input('timerange',null);

			$sortBy = $sortBy == null ? 'created_at' : $sortBy;

			$_rlg([
				"perPage" => $perPage,
				"search" => $search,
				"sortBy" => $sortBy,
				"sortDirection" => $sortDirection,
				"status" => $status,
			]);

			// clean up sortBy to prevent issues
                /*
                if($sortBy == 'owner'){
                    $sortBy = 'user_id';
                } elseif($sortBy == 'task'){
                    $sortBy = 'task_id';
                }
                // */

			// return response()->json($res);

			$records = Posts::query()
                ->where('user_id',$user->id)
			;

			if($search){
				$records = $records
					->where('title', 'like', "%{$search}%")
					->orWhere('body', 'like', "%{$search}%")
				;

				$_rlg("added search filter");
			}

			// filter for task status
			if($status !== null){
				$_rlg("added status filter -> $status");
				$records = $records->where('privacy_state',$status);
			}

			if($t_range){
				$records = $records->timeRange($t_range);
			}

			$sortBy = $sortBy == null || $sortBy == '' ? 'created_at' : $sortBy;

			$records = $records
				// ->with(['creator' => fn($q) => $q->withCount('mynotes')])
				->orderBy($sortBy, $sortDirection)
				->paginate($perPage);

			/*
			for($i = 0;$i < count($users);$i++){
				$users[$i]->role_name = $users[$i]->myRoles?->role_name;
				$users[$i]->role_permissions = $users[$i]->myRoles?->role_permissions;
			}
			*/

			$res['result'] = true;
			$res['sendme'] = $records;
			$res['message'] = $msg;
		}

		if(!self::$showlogs){
			if(array_key_exists('runlog',$res)){
				unset($res['runlog']);
			}
		}

		return response()->json($res);
	}

	public function get_my_notes_stats(Request $req){
		$res = $this->dftres;
		$msg = "didnt even get to start";
		$alldata = $req->all();
		$out = null;

		/*
		$passed = $req->validate([
			'condition' => ['required']
		]);
		// */

		// utils
			$update_runlog = function($wot) use (&$res){
				$res['runlog'][] = $wot;
			};
			$update_msg = function($wot,$logit = true) use (&$msg,&$update_runlog){
				$msg = $wot;
				if($logit){
					$update_runlog($wot);
				}
			};
			$_msg = function($w,$l = true) use (&$update_msg){
				$update_msg($w,$l);
			};
			$_rlg = function($w) use (&$update_runlog){
				$update_runlog($w);
			};

			$stats = [];
			$_statme = function(array $s ) use (&$stats){
				$dvl = rand(0,500);
				$dft = [
					"value" => $dvl,
					"valtype" => 'number',			// either number, string, date or plain
					"label" => "Total Debtors",
					"type" => $dvl > 250 ? "success" : ($dvl > 200 ? "primary" : "danger"),
					"icon" => "defined:debtors"
				];
				$stats[] = [...$dft,...$s];
			};

		// ops begin
		if($this->ili()){
			$res['success'] = true;
            $user = self::cur_user();
			$_msg("trying to get your stats");

			$perPage = $req->input('per_page', 10);
			$search = $req->input('search',null);
			$status = $req->input('status',null);
			$sortBy = $req->input('sort_by', 'credit_balance');
			$sortDirection = $req->input('sort_direction', 'desc');
			$t_range = $req->input('timerange', null);

			// filters
			$ex_type = $req->input('expense_type',null);

			$search = $search == '*' ? null : $search;

			$res['runlog'][] = [
				"perPage" => $perPage,
				"search" => $search,
				"sortBy" => $sortBy,
				"sortDirection" => $sortDirection,
			];

			$records = Posts::query()
                ->where('user_id',$user->id)
			;

			if($search){
				$records = $records
					->orWhere('title', 'like', "%{$search}%")
					->orWhere('body', 'like', "%{$search}%")
				;
				$_rlg("added search filter");
			}

			// filter for task status
			if($status !== null){
				$_rlg("added status filter -> $status");
				$records = $records->where('privacy_state',$status);
			}

			if($t_range){
				$records = $records->timeRange($t_range);
			}

			$sortBy = $sortBy == null || $sortBy == '' ? 'created_at' : $sortBy;

			$posts = (clone $records);

			// the prev was left in case i feel like attaching the filters to stats too
			// stat of stats processing, get it :)
			$all_posts = (clone $posts);

			// total expenses
			$statval = (clone $records)->where('user_id',$user->id)->count();
            $allposts = $statval;
			$_statme(
				[
					"value" => $statval,
					"label" => "All Notes",
					"type" => "primary",
					"icon" => "defined:notes"
				]
			);

			$statval = (clone $all_posts)->where('privacy_state',1)->count();
            $p_count = $statval;
			$_statme(
				[
					"value" => $statval,
					"label" => "Public Notes",
					"type" => $statval > 0 ? "success" : "primary",
					"icon" => "defined:notes"
				]
			);
			$statval = (clone $all_posts)->where('privacy_state',2)->count();
            $p_count += $statval;
			$_statme(
				[
					"value" => $statval,
					"label" => "Private Notes",
					"type" => $statval > 0 ? "success" : "primary",
					"icon" => "defined:notes"
				]
			);
			$statval = $allposts - $p_count;
			$_statme(
				[
					"value" => $statval,
					"label" => "stealth Notes",
					"type" => $statval > 0 ? "success" : "primary",
					"icon" => "defined:anonymous"
				]
			);

			$out = $stats;

			/*
			for($i = 0;$i < count($users);$i++){
				$users[$i]->role_name = $users[$i]->myRoles?->role_name;
				$users[$i]->role_permissions = $users[$i]->myRoles?->role_permissions;
			}
			*/

			$_msg("all notes stats fetched");
			$res['result'] = true;
			$res['sendme'] = $out;
			$res['message'] = $msg;
		}

		// dd($res);

		if(!self::$showlogs){
			if(array_key_exists('runlog',$res)){
				unset($res['runlog']);
			}
		}

		return response()->json($res);
	}

    public function add_edit_note(Request $req){
		$res = $this->dftres;
		$alldata = $req->all();
		$msg = "didnt even get to start";
		$out = null;

		// /*
		$passed = $req->validate([
			'cur_purpose' => ['required'],
			'post_id' => ['sometimes'],
			'title' => ['required'],
			'post_body' => ['required'],
			'privacy_state' => ['required'],
			'tags_actual' => ['sometimes'],
			'doctype' => ['required','string'],
		]);
		// */

		// utils
			$update_runlog = function($wot) use (&$res){
				$res['runlog'][] = $wot;
			};
			$update_msg = function($wot,$logit = true) use (&$msg,&$update_runlog){
				$msg = $wot;
				if($logit){
					$update_runlog($wot);
				}
			};
			$_msg = function($w,$l = true) use (&$update_msg){
				$update_msg($w,$l);
			};
			$_rlg = function($w) use (&$update_runlog){
				$update_runlog($w);
			};

		// ops begin
		if($this->ili()){
			$res['success'] = true;
			$update_msg('starting the procedure');
			$reslt = false;
            $note = null;

            $_rlg(['passed' => $passed]);
            $meth = $passed['cur_purpose'];
            $user = self::cur_user();
            $u_id = $user->id;

            $tags = explode(',',$passed['tags_actual']);

            $newrec = [
                'privacy_state' => $passed['privacy_state'],
                'title' => $passed['title'],
                'body' => $passed['post_body'],
                'tags' => $tags,
                'doctype' => $passed['doctype'],
				'edited_at' => Carbon::now()
            ];

            if($meth == 'edit'){
                $_msg('editing the note');

                if($passed['post_id'] == null){
                    $_msg('no post_id passed');
                } else {
                    $p_id = $passed['post_id'];
                    $note = Posts::query()->where('id',$p_id)->first();

                    if($note == null){
                        $_msg("Invalid note id passed");
                    } else {
                        $_msg("Note found");

                        if($note->user_id !== $u_id){
                            $_msg('This note doesnt belong to you');
                        } else {
                            $_msg('editing note');
                            $note->update($newrec);
                            $reslt = true;
                        }
                    }
                }
            } else {
                $newrec['user_id'] = $u_id;
                $_msg('adding the note');

                $note = Posts::query()->create($newrec);
                $reslt = true;
                $_msg('Note added successfully');
            }

			$out = $note;
			// $reslt = false;

			$res['result'] = $reslt;
			$res['sendme'] = $out;
			$res['message'] = $msg;
		}

		if(!self::$showlogs){
			if(array_key_exists('runlog',$res)){
				unset($res['runlog']);
			}
		}

		return response()->json($res);
	}

	public function add_view(Request $req){
		$res = $this->dftres;
		$alldata = $req->all();
		$msg = "didnt even get to start";
		$out = null;
		$reslt = false;

		// /*
		$passed = $req->validate([
				'post_id' => ['required'],
				'user_id' => ['sometimes']
			]
		);
		// */

		// utils
			$update_runlog = function($wot) use (&$res){
				$res['runlog'][] = $wot;
			};
			$update_msg = function($wot,$logit = true) use (&$msg,&$update_runlog){
				$msg = $wot;
				if($logit){
					$update_runlog($wot);
				}
			};
			$_msg = function($w,$l = true) use (&$update_msg){
				$update_msg($w,$l);
			};
			$_rlg = function($w) use (&$update_runlog){
				$update_runlog($w);
			};

		// ops begin
		if($this->ili() || true){
			$res['success'] = true;

			$pid = $passed['post_id'];
			$uid = isset($passed['user_id']) ? $passed['user_id'] : null;
			$mypost = Posts::query()
				->where('id',$pid)
				->where('privacy_state','<>',2)		// not private
				->where('privacy_state','<>',5)		// not shadowed
				// ->with(['creator' => fn($q) => $q->withCount('mynotes')])
				->first()
			;

			if($mypost == null){
				$_msg('invalid post passed');
			} else {
				$_msg('post found');
				$out = $mypost;

				$newrec = [
					"user_id" => $uid,
					"post_id" => $pid,
				];
				views::create($newrec);

				$mypost->views_count = $mypost->views_count + 1;
				$mypost->update();
				$mypost->refresh();

				$reslt = true;
				$_msg('view registered');
			}

			$res['result'] = $reslt;
			$res['sendme'] = $out;
			$res['message'] = $msg;
		}

		if(!self::$showlogs){
			if(array_key_exists('runlog',$res)){
				unset($res['runlog']);
			}
		}

		return response()->json($res);
	}

	public function get_public_notes(Request $req){
		$res = $this->dftres;
		$alldata = $req->all();
		$msg = "didnt even get to start";
		$out = null;

		/*
		$passed = $req->validate([
			'condition' => ['required']
		]);
		// */

		// utils
			$update_runlog = function($wot) use (&$res){
				$res['runlog'][] = $wot;
			};
			$update_msg = function($wot,$logit = true) use (&$msg,&$update_runlog){
				$msg = $wot;
				if($logit){
					$update_runlog($wot);
				}
			};
			$_msg = function($w,$l = true) use (&$update_msg){
				$update_msg($w,$l);
			};
			$_rlg = function($w) use (&$update_runlog){
				$update_runlog($w);
			};

		// ops begin
		if($this->ili() || true){
			$res['success'] = true;
			$msg = "retreiving your notes";
            $user = $this->cur_user();

			$perPage = $req->input('per_page', 15);
			$search = $req->input('search',null);
			$sortBy = $req->input('sort_by', 'updated_at');
			$sortDirection = $req->input('sort_direction', 'desc');

			// filters
			// $status = $req->input('status',null);
			$status = 1;
			$t_range = $req->input('timerange',null);
			$sortBy = $sortBy == null || $sortBy == '' ? 'updated_at' : $sortBy;

			$_rlg([
				"perPage" => $perPage,
				"search" => $search,
				"sortBy" => $sortBy,
				"sortDirection" => $sortDirection,
				"status" => $status,
			]);

			$records = Posts::query()
                ->where('id','<>',null)
			;

			if($search){
				$records = $records
					->where('title', 'like', "%{$search}%")
					->orWhere('body', 'like', "%{$search}%")
				;

				$_rlg("added search filter");
			}

			// filter for status
			if($status !== null){
				$records = $records->where('privacy_state',$status);
				$_rlg("added status filter -> $status");
			}

			if($t_range){
				$records = $records->timeRange($t_range);
			}

			$records = $records
				->with(['creator' => fn($q) => $q->withCount('mynotes')])
				->orderBy($sortBy, $sortDirection)
				->paginate($perPage);

			$res['result'] = true;
			$res['sendme'] = $records;
			$res['message'] = $msg;
		}

		if(!self::$showlogs){
			if(array_key_exists('runlog',$res)){
				unset($res['runlog']);
			}
		}

		return response()->json($res);
	}

	public function get_anonymous_notes(Request $req){
		$res = $this->dftres;
		$alldata = $req->all();
		$msg = "didnt even get to start";
		$out = null;

		/*
		$passed = $req->validate([
			'condition' => ['required']
		]);
		// */

		// utils
			$update_runlog = function($wot) use (&$res){
				$res['runlog'][] = $wot;
			};
			$update_msg = function($wot,$logit = true) use (&$msg,&$update_runlog){
				$msg = $wot;
				if($logit){
					$update_runlog($wot);
				}
			};
			$_msg = function($w,$l = true) use (&$update_msg){
				$update_msg($w,$l);
			};
			$_rlg = function($w) use (&$update_runlog){
				$update_runlog($w);
			};

		// ops begin
		if($this->ili() || true){
			$res['success'] = true;
			$msg = "retreiving anonymous notes";
            $user = $this->cur_user();

			$perPage = $req->input('per_page', 15);
			$search = $req->input('search',null);
			$sortBy = $req->input('sort_by', 'updated_at');
			$sortDirection = $req->input('sort_direction', 'desc');

			// filters
			// $status = $req->input('status',null);
			$status = 6;
			$t_range = $req->input('timerange',null);
			$sortBy = $sortBy == null || $sortBy == '' ? 'updated_at' : $sortBy;

			$_rlg([
				"perPage" => $perPage,
				"search" => $search,
				"sortBy" => $sortBy,
				"sortDirection" => $sortDirection,
				"status" => $status,
			]);

			$records = Posts::query()
                ->where('id','<>',null)
			;

			if($search){
				$records = $records
					->where('title', 'like', "%{$search}%")
					->orWhere('body', 'like', "%{$search}%")
				;

				$_rlg("added search filter");
			}

			// filter for status
			if($status !== null){
				$records = $records->where('privacy_state',$status);
				$_rlg("added status filter -> $status");
			}

			if($t_range){
				$records = $records->timeRange($t_range);
			}

			$records = $records
				// ->with(['creator' => fn($q) => $q->withCount('mynotes')])
				->orderBy($sortBy, $sortDirection)
				->paginate($perPage);

			$res['result'] = true;
			$res['sendme'] = $records;
			$res['message'] = $msg;
		}

		if(!self::$showlogs){
			if(array_key_exists('runlog',$res)){
				unset($res['runlog']);
			}
		}

		return response()->json($res);
	}
}
