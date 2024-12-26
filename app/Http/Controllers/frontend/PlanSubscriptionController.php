<?php
namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\BookSeries;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Course;
use App\Models\Medium;
use App\Models\SchoolClass;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionPlanPack;
use App\Models\SubscriptionPurchase;
use App\Models\TransactionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PlanSubscriptionController extends Controller
{
    private array $data = [];
    public function planDetails(Request $request, $id)
    {
        $userId = auth()->check() ? auth()->id() : null;
        $planId = base64_decode($id);
        $type = $request->query('type'); // Get the 'type' query parameter

        $this->data['plan_id'] = $planId;
        $this->data['categories'] = getParentCategories();
        $this->data['boards'] = Board::pluck('name', 'id');
        $this->data['mediums'] = Medium::pluck('name', 'id');
        $this->data['bookSeries'] = BookSeries::pluck('name', 'id');
        $this->data['classes'] = SchoolClass::pluck('name', 'id');
        $this->data['plan'] = SubscriptionPlan::with('subscriptionPlanFeature', 'subscriptionPlanPrice', 'subscriptionPlanPack')->whereid($planId)->first();
        $sessionId = $userId ? null : $request->input('session_id');
        $conditions = [
            'status' => 'active',
            'item_id' => $planId,
        ];
        if ($userId) {
            $conditions['user_id'] = $userId;
        } else {
            $conditions['session_id'] = $sessionId;
        }
        // Retrieve cart items based on conditions
        $this->data['cart'] = Cart::where($conditions)->get();
        $this->data['type'] = $type; // Pass type to the view

        // return $this->data['cart'];
        return view('frontend.plan-details', $this->data);
    }
    public function getBookSeries(Request $request)
    {
        $bookSeries = BookSeries::where('board_id', $request->board_id)
            ->where('medium_id', $request->medium_id)
            ->pluck('name', 'id');
        return response()->json($bookSeries);
    }
    public function getSubcategories($categoryId)
    {
        $subcategories = Category::where('parent_id', $categoryId)->pluck('name', 'id');
        return response()->json($subcategories);
    }
    // For get Academic Courses
    public function getCoursesByCategory(Request $request, $id)
    {
        try {
            $userId = auth()->check() ? auth()->id() : null;
            $sessionId = $userId ? null : $request->input('session_id');
            $type = $request->input('type'); // Get the type from the request

            // Check if the request is for free courses and validate the plan
            if ($type === 'free-courses') {
                $planPack = SubscriptionPlanPack::where('id', $planId)->first();

                // Ensure the plan pack has free_academic_courses available
                if (!$planPack || $planPack->free_academic_courses <= 0) {
                    return response()->json(['error' => 'No free academic courses available for this plan.'], 403);
                }
            }
            $query = Course::where('category_id', $id)
                ->whereHas('metadataValues', function ($query) use ($request) {
                    $query->where('field_name', 'board')
                        ->where('field_value', $request->input('board_id'));
                })
                ->whereHas('metadataValues', function ($query) use ($request) {
                    $query->where('field_name', 'medium')
                        ->where('field_value', $request->input('medium_id'));
                })
                ->whereHas('metadataValues', function ($query) use ($request) {
                    $query->where('field_name', 'series')
                        ->where('field_value', $request->input('book_series_id'));
                })
                ->whereHas('metadataValues', function ($query) use ($request) {
                    $query->where('field_name', 'class')
                        ->where('field_value', $request->input('class_id'));
                });

            $courses = $query->withCount([
                'cartItems as in_cart' => function ($query) use ($userId, $sessionId, $request) {
                    $query->where(function ($q) use ($userId, $sessionId) {
                        if ($userId) {
                            $q->where('user_id', $userId)
                                ->where('item_id', $request->item_id)
                                ->where('status', 'active');
                        } else {
                            $q->where('session_id', $sessionId)
                                ->where('item_id', $request->item_id)
                                ->where('status', 'active');
                        }
                    });
                },
            ])->get();

            // Apply 'free-courses' logic if type is provided
            if ($type === 'free-courses') {
                $courses = $courses->map(function ($course) {
                    $course->price = 0;
                    $course->discount_type = 'flat';
                    $course->discount_value = 0;
                    return $course;
                })->filter(function ($course) {
                    return $course->in_cart === 0; // Exclude courses already in the cart
                });
            }
            // Re-index the collection to maintain consistent response format
            $courses = $courses->values();

            return response()->json($courses);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    // For get Non-Academic Courses
    public function getCoursesBySubCategory(Request $request, $id)
    {
        try {
            $userId = auth()->check() ? auth()->id() : null;
            $sessionId = $userId ? null : $request->input('session_id');
            $type = $request->input('type'); // Get the type from the request

            // Check if the request is for free courses and validate the plan
            if ($type === 'free-courses') {
                $planPack = SubscriptionPlanPack::where('plan_id', $request->item_id)->first();
                // Ensure the plan pack has non_academic_free_courses available
                if (!$planPack || $planPack->non_academic_free_courses <= 0) {
                    return response()->json(['error' => 'No free non-academic courses available for this plan.'], 403);
                }
            }

            $category = Category::find($id);
            $coursesQuery = null;

            if ($category && $category->subcategories()->exists()) {
                $coursesQuery = Course::where('category_id', 2)
                    ->whereIn('sub_category_id', $category->subcategories->pluck('id'));
            } else {
                $coursesQuery = Course::where('category_id', 2)
                    ->where('sub_category_id', $id);
            }

            $courses = $coursesQuery->withCount([
                'cartItems as in_cart' => function ($query) use ($userId, $sessionId, $request) {
                    $query->where(function ($q) use ($userId, $sessionId, $request) {
                        if ($userId) {
                            $q->where('user_id', $userId)
                                ->where('item_id', $request->item_id)
                                ->where('status', 'active');
                        } else {
                            $q->where('session_id', $sessionId)
                                ->where('item_id', $request->item_id)
                                ->where('status', 'active');
                        }
                    });
                },
            ])->get();

            // Apply 'free-courses' logic if type is provided
            if ($type === 'free-courses') {
                $courses = $courses->map(function ($course) {
                    $course->price = 0;
                    $course->discount_type = 'flat';
                    $course->discount_value = 0;
                    return $course;
                })->filter(function ($course) {
                    return $course->in_cart === 0; // Exclude courses already in the cart
                });
            }

            // Re-index the collection to maintain consistent response format
            $courses = $courses->values();

            return response()->json($courses);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    public function showCart(Request $request)
    {
        $userId = $request->query('user_id');
        $sessionId = $request->query('session_id');
        if (Auth::check()) {
            $userId = base64_decode($userId); // Decode user ID if encrypted
            $this->data = $this->getCartData(['user_id' => Auth::id()]);
        } elseif ($sessionId) {
            $this->data = $this->getCartData(['session_id' => $sessionId]);
        }
        // Check if cartItems exist and are not empty
        $itemId = $this->data['cartItems'][0]->item_id ?? null;
        // Call checkDiscount only if itemId is not null
        if ($itemId !== null) {
            $this->data['plan_packs'] = checkDiscount($itemId, $sessionId);
            $this->data['plan'] = SubscriptionPlan::where('id', $itemId)->first();

            // Safely access free_academic_courses and free_nonacademic_courses
            $freeAcademicCourses = isset($this->data['plan_packs']['free_academic_courses'])
            ? (int) $this->data['plan_packs']['free_academic_courses']
            : 0;

            $freeNonAcademicCourses = isset($this->data['plan_packs']['free_nonacademic_courses'])
            ? (int) $this->data['plan_packs']['free_nonacademic_courses']
            : 0;
            // Query the cart table to count the number of active academic and non-academic courses
            $academicCount = Cart::where('item_id', $itemId)->where('item_type', 'academic_course')
                ->where('type', 'free')->where('status', 'active')
                ->where(function ($query) use ($userId, $sessionId) {
                    if ($userId) {
                        $query->where('user_id', $userId);
                    } else {
                        $query->where('session_id', $sessionId);
                    }
                })->count();

            $nonAcademicCount = Cart::where('item_id', $itemId)->where('item_type', 'nonacademic_course')
                ->where('type', 'free')->where('status', 'active')
                ->where(function ($query) use ($userId, $sessionId) {
                    if ($userId) {
                        $query->where('user_id', $userId);
                    } else {
                        $query->where('session_id', $sessionId);
                    }
                })->count();

            // Check if the counts match the allowed free courses
            if ($academicCount >= $freeAcademicCourses) {
                $this->data['plan_packs']['free_academic_courses'] = 0; // Mark as consumed
            }
            if ($nonAcademicCount >= $freeNonAcademicCourses) {
                $this->data['plan_packs']['free_nonacademic_courses'] = 0; // Mark as consumed
            } // Check if the plan is a free trial
            $this->data['isFreeTrial'] = $this->data['plan']->is_free_trial == 1;
            // If free trial, adjust discount and grandTotal
            if ($this->data['isFreeTrial']) {
                $this->data['totalDiscount'] = $this->data['totalAmount']; // Discount is the total amount
                $this->data['grandTotal'] = 0; // Grand total is 0
            }
        }
        return view('frontend.cart', $this->data);
    }
    private function getCartData(array $filters)
    {
        $cartItems = Cart::with('getCourses')->where($filters)->where('status', 'active')->get();
        $itemsCount = $cartItems->count();
        $totalAmount = $cartItems->sum('price');
        $totalDiscount = $cartItems->sum('discount');
        return [
            'cartItems' => $cartItems,
            'itemsCount' => $itemsCount,
            'totalAmount' => $totalAmount,
            'totalDiscount' => $totalDiscount,
            'grandTotal' => $totalAmount - $totalDiscount,
        ];
    }
    public function deleteItemFromCart(Request $request)
    {
        $cartId = $request->input('cart_id');
        // Perform the delete action
        $cartItem = Cart::find($cartId);
        if ($cartItem) {
            $cartItem->update(['status' => 'cancelled']);
        }
        // Recalculate the cart data
        $cartItems = Cart::where('item_id', $cartItem->item_id)->where('session_id', $request->input('session_id'))->where('status', 'active')->with('getCourses')->get();
        $itemsCount = $cartItems->count();
        $totalAmount = $cartItems->sum('price');
        $totalDiscount = $cartItems->sum('discount');
        // return $cartItems;
        $planId = $cartItem->first()->item_id;
        $plan_packs = checkDiscount($planId, $request->input('session_id'));
        // $this->data['plan'] = SubscriptionPlan::where('id', $planId)->first();
        return response()->json([
            'status' => 'success',
            'message' => 'Item removed successfully',
            'data' => [
                'cartItems' => $cartItems,
                'itemsCount' => $itemsCount,
                'totalAmount' => $totalAmount,
                'plan_packs' => $plan_packs,
            ],
        ]);
    }
    public function processCheckout(Request $request)
    {
        if (!Auth::check()) {
            // Store cart data in session
            session(['cart_data' => $request->all()]);
            return redirect()->route('login')->with('message', 'Please login to proceed with checkout.');
        }
        $userId = auth()->id();
        $planId = $request->plan_id;
        $plan = SubscriptionPlan::findOrFail($planId);
        $existingSubscription = SubscriptionPurchase::where('user_id', $userId)
            ->where('plan_id', $planId)
            ->first();
        if ($existingSubscription) {
            return redirect()->back()->with('error', 'You have already purchased this subscription plan. Please upgrade your plan from the dashboard.');
        }
        // Prepare the plan details and courses JSON
        $planJson = [
            'plan_id' => $plan->id,
            'name' => $plan->name,
            'plan_type' => $plan->plan_type,
            'currency' => $plan->currency,
            'bg_color' => $plan->bg_color,
            'is_recommended' => $plan->is_recommended,
            'is_free_trial' => $plan->is_free_trial,
            'description' => $plan->description,
            'status' => $plan->status,
            'start_date' => now(),
            'end_date' => now()->addDays(15),
        ];
        $academicCourseIds = $request->cart_items;
        $academicCourses = Course::whereIn('id', $academicCourseIds)
            ->where('category_id', 1)
            ->get(['id', 'category_id', 'sub_category_id', 'course_name', 'price', 'discount_type', 'discount_value', 'is_active']);
        $nonAcademicCourses = Course::whereIn('id', $academicCourseIds)
            ->where('category_id', 2)
            ->get(['id', 'category_id', 'sub_category_id', 'course_name', 'price', 'discount_type', 'discount_value', 'is_active']);
        $coursesJson = [
            'academic_courses' => $academicCourses->map(fn($course) => $course->toArray())->toArray(),
            'non_academic_courses' => $nonAcademicCourses->map(fn($course) => $course->toArray())->toArray(),
        ];
        // Handle free trial
        if ($request->is_free_trial) {
            SubscriptionPurchase::create([
                'user_id' => $userId,
                'plan_id' => $planId,
                'start_date' => now(),
                'end_date' => now()->addDays(15),
                'plan_json' => json_encode($planJson),
                'courses_json' => json_encode($coursesJson),
                'transaction_id' => 'freetrial-plan-not-have-transaction-log-id',
                'status' => 'active',
            ]);
            Cart::where('user_id', $userId)->delete();
            return redirect()->route('user.dashboard')->with('message', 'Free trial for 15 days added.');
        }
        // Validate incoming request
        $request->validate([
            'razorpay_payment_id' => 'required|string',
            'total_amount' => 'required|numeric',
            'plan_id' => 'required|integer',
            'cart_items' => 'required|array',
        ]);
        try {
            // Save TransactionLog
            $transactionLog = TransactionLog::create([
                'plan_id' => $planId,
                'user_id' => $userId,
                'txn_id' => $request->razorpay_payment_id,
                'coupon_id' => null,
                'payment_gateway' => 'razorpay',
                'payment_id' => $request->razorpay_payment_id,
                'cart' => json_encode($request->cart_items),
                'total_amount' => $request->total_amount,
                'currency' => 'INR',
                'quantity' => count($request->cart_items),
                'transaction_for' => 'Subscription Purchase',
                'payment_details' => json_encode($request->all()),
                'payment_state' => 'success',
                'payer_payment_method' => $request->payer_payment_method ?? 'unknown',
                'payer_status' => 'completed',
            ]);
            // Save SubscriptionPurchase
            SubscriptionPurchase::create([
                'user_id' => $userId,
                'plan_id' => $planId,
                'start_date' => now(),
                'end_date' => now()->addYear(),
                'plan_json' => json_encode($planJson),
                'courses_json' => json_encode($coursesJson),
                'transaction_id' => $transactionLog->id,
                'status' => 'active',
            ]);
            // Clear the user's cart
            Cart::where('user_id', $userId)->delete();
            return response()->json(['message' => 'Payment successful, subscription activated.']);
        } catch (\Exception $e) {
            // Save failed transaction in TransactionLog
            TransactionLog::create([
                'plan_id' => $planId,
                'user_id' => $userId,
                'txn_id' => $request->razorpay_payment_id ?? 'failed-txn-id',
                'coupon_id' => null,
                'payment_gateway' => 'razorpay',
                'payment_id' => $request->razorpay_payment_id ?? null,
                'cart' => json_encode($request->cart_items),
                'total_amount' => $request->total_amount,
                'currency' => 'INR',
                'quantity' => count($request->cart_items),
                'transaction_for' => 'Subscription Purchase',
                'payment_details' => json_encode($request->all()),
                'payment_state' => 'failed',
                'payer_payment_method' => $request->input('payer_payment_method', 'unknown'),
                'payer_status' => 'failed',
            ]);
            return response()->json(['message' => 'Payment failed, please try again.', 'error' => $e->getMessage()], 500);
        }
    }

    // Some old function
    public function OLDgetCoursesWithoutPackFreeCourses(Request $request, $id)
    {
        try {
            $userId = auth()->check() ? auth()->id() : null;
            $sessionId = $userId ? null : $request->input('session_id');
            $courses = Course::where('category_id', $id)
                ->whereHas('metadataValues', function ($query) use ($request) {
                    $query->where(function ($subQuery) use ($request) {
                        $subQuery->where('field_name', 'board')
                            ->where('field_value', $request->input('board_id'));
                    });
                })
                ->whereHas('metadataValues', function ($query) use ($request) {
                    $query->where(function ($subQuery) use ($request) {
                        $subQuery->where('field_name', 'medium')
                            ->where('field_value', $request->input('medium_id'));
                    });
                })
                ->whereHas('metadataValues', function ($query) use ($request) {
                    $query->where(function ($subQuery) use ($request) {
                        $subQuery->where('field_name', 'series')
                            ->where('field_value', $request->input('book_series_id'));
                    });
                })
                ->whereHas('metadataValues', function ($query) use ($request) {
                    $query->where(function ($subQuery) use ($request) {
                        $subQuery->where('field_name', 'class')
                            ->where('field_value', $request->input('class_id'));
                    });
                })
                ->with('metadataValues')
                ->withCount([
                    'cartItems as in_cart' => function ($query) use ($userId, $sessionId) {
                        $query->where(function ($q) use ($userId, $sessionId) {
                            if ($userId) {
                                $q->where('user_id', $userId)->where('item_id', $request->item_id)->where('status', 'active');
                            } else {
                                $q->where('session_id', $sessionId)->where('item_id', $request->item_id)->where('status', 'active');
                            }
                        });
                    },
                ])
                ->get();
            return response()->json($courses);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    public function OLDgetCoursesBySubCategoryWithoutPackFreeCourses(Request $request, $id)
    {
        try {
            $userId = auth()->check() ? auth()->id() : null;
            $sessionId = $userId ? null : $request->input('session_id');
            $type = $request->input('type'); // Get the type from the request

            $category = Category::find($id);
            if ($category && $category->subcategories()->exists()) {
                $courses = Course::where('category_id', 2)
                    ->whereIn('sub_category_id', $category->subcategories->pluck('id'))
                    ->withCount([
                        'cartItems as in_cart' => function ($query) use ($userId, $sessionId, $request) {
                            $query->where(function ($q) use ($userId, $sessionId, $request) {
                                if ($userId) {
                                    $q->where('user_id', $userId)->where('item_id', $request->item_id)->where('status', 'active');
                                } else {
                                    $q->where('session_id', $sessionId)->where('item_id', $request->item_id)->where('status', 'active');
                                }
                            });
                        },
                    ])
                    ->get();
            } else {
                $courses = Course::where('category_id', 2)
                    ->where('sub_category_id', $id)
                    ->withCount([
                        'cartItems as in_cart' => function ($query) use ($userId, $sessionId, $request) {
                            $query->where(function ($q) use ($userId, $sessionId, $request) {
                                if ($userId) {
                                    $q->where('user_id', $userId)->where('item_id', $request->item_id)->where('status', 'active');
                                } else {
                                    $q->where('session_id', $sessionId)->where('item_id', $request->item_id)->where('status', 'active');
                                }
                            });
                        },
                    ])
                    ->get();
            }
            // dd($courses);
            return response()->json($courses);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    public function OLDprocessCheckout(Request $request)
    {
        try {
            // Check if the user is logged in
            if (!Auth::check()) {
                // Store cart data in session
                session(['cart_data' => $request->all()]);
                return redirect()->route('login')->with('message', 'Please login to proceed with checkout.');
            }
            // Fetch the cart data from session
            $cartItems = session('cart_data');
            if (!$cartItems) {
                return redirect()->route('/')->with('error', 'Your cart is empty.');
            }
            $api = new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));
            $academicCourseIds = $cartItems['cart_items'];
            $nonAcademicCourseIds = [];
            $academicCourses = Course::whereIn('id', $academicCourseIds)
                ->where('category_id', 1)
                ->get(['id', 'category_id', 'sub_category_id', 'course_name', 'price', 'discount_type', 'discount_value', 'is_active']);
            $nonAcademicCourses = Course::whereIn('id', $academicCourseIds)
                ->where('category_id', 2)
                ->get(['id', 'category_id', 'sub_category_id', 'course_name', 'price', 'discount_type', 'discount_value', 'is_active']);
            // Format the courses data into JSON
            $coursesJson = [
                'academic_courses' => $academicCourses->map(function ($course) {
                    return [
                        'course_id' => $course->id,
                        'category_id' => $course->category_id,
                        'sub_category_id' => $course->sub_category_id,
                        'course_name' => $course->course_name,
                        'price' => $course->price,
                        'discount_type' => $course->discount_type,
                        'discount_value' => $course->discount_value,
                        'is_active' => $course->is_active,
                    ];
                })->toArray(),
                'non_academic_courses' => $nonAcademicCourses->map(function ($course) {
                    return [
                        'course_id' => $course->id,
                        'category_id' => $course->category_id,
                        'sub_category_id' => $course->sub_category_id,
                        'course_name' => $course->course_name,
                        'price' => $course->price,
                        'discount_type' => $course->discount_type,
                        'discount_value' => $course->discount_value,
                        'is_active' => $course->is_active,
                    ];
                })->toArray(),
            ];
            $plan = SubscriptionPlan::findOrFail($planId);
            // Prepare plan details JSON
            $planJson = [
                'plan_id' => $plan->id,
                'name' => $plan->name,
                'plan_type' => $plan->plan_type,
                'currency' => $plan->currency,
                'bg_color' => $plan->bg_color,
                'is_recommended' => $plan->is_recommended,
                'is_free_trial' => $plan->is_free_trial,
                'description' => $plan->description,
                'status' => $plan->status,
                'start_date' => now(),
                'end_date' => now()->addDays(15),
            ];
            // Capture the payment
            $payment = $api->payment->fetch($request->razorpay_payment_id);
            $payment->capture(['amount' => $payment->amount]);
            // Save transaction log
            $transaction = TransactionLog::create([
                'plan_id' => $plan->id,
                'user_id' => Auth::id(),
                'txn_id' => $payment->id,
                'payment_gateway' => 'Razorpay',
                'payment_id' => $payment->id,
                'cart' => json_encode($cartItems),
                'total_amount' => $request->total_amount,
                'currency' => $payment->currency,
                'quantity' => count($academicCourseIds) + count($nonAcademicCourseIds),
                'transaction_for' => 'subscription',
                'payment_state' => 'completed',
                'payment_details' => json_encode($payment),
            ]);
            // Save subscription purchase
            SubscriptionPurchase::create([
                'user_id' => Auth::id(),
                'plan_id' => $plan->id,
                'start_date' => now(),
                'end_date' => now()->addDays(15),
                'plan_json' => json_encode($planJson),
                'courses_json' => json_encode($coursesJson),
                'transaction_id' => $transaction->id,
                'status' => 'active',
            ]);
            // Clear the cart session data
            session()->forget('cart_data');
            // Clear the cart
            Cart::where('user_id', Auth::id())->delete();
            return redirect()->route('user.dashboard')->with('success', 'Checkout successful!');
        } catch (\Exception $e) {
            // Log the exception for debugging
            \Log::error('Checkout Process Failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            // Redirect back with an error message
            return redirect()->back()->with('error', 'An error occurred during the checkout process. Please try again later.');
        }
    }
}
