@extends('layouts.app')

@section('content')
    <div x-data="productionManagementPage()" class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- PAGE HEADER --}}
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Production Management</h1>
                <p class="mt-1 text-sm text-gray-500">
                    View assigned production plans and manage your production tasks.
                </p>
            </div>

            {{-- SUMMARY CARDS --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <template x-for="item in summaryCards" :key="item.label">
                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500" x-text="item.label"></p>
                            <span class="rounded-lg bg-purple-100 p-2 text-purple-700">
                                <i :class="item.icon"></i>
                            </span>
                        </div>
                        <p class="mt-3 text-2xl font-bold text-gray-900" x-text="item.value"></p>
                        <p class="mt-1 text-xs text-gray-500" x-text="item.description"></p>
                    </div>
                </template>
            </div>

            {{-- MAIN CONTENT --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                {{-- TABS --}}
                <div class="border-b border-gray-200 px-4">
                    <nav class="flex gap-8">
                        <button type="button" @click="activeTab = 'plans'"
                            :class="activeTab === 'plans' ? 'border-purple-600 text-purple-700' :
                                'border-transparent text-gray-500'"
                            class="border-b-2 px-1 py-3 text-sm font-semibold">
                            <i class="fas fa-clipboard-list mr-2"></i>
                            Production Plans
                            <span class="ml-2 rounded-full bg-gray-100 px-2 py-0.5 text-xs" x-text="plans.length"></span>
                        </button>

                        <button type="button" @click="activeTab = 'tasks'"
                            :class="activeTab === 'tasks' ? 'border-purple-600 text-purple-700' :
                                'border-transparent text-gray-500'"
                            class="border-b-2 px-1 py-3 text-sm font-semibold">
                            <i class="fas fa-tasks mr-2"></i>
                            Production Tasks
                            <span class="ml-2 rounded-full bg-gray-100 px-2 py-0.5 text-xs" x-text="tasks.length"></span>
                        </button>
                    </nav>
                </div>

                {{-- PRODUCTION PLANS --}}
                <div x-show="activeTab === 'plans'" x-cloak>
                    <div class="border-b border-gray-100 p-4">
                        <h2 class="text-base font-semibold text-gray-900">Assigned Production Plans</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            View production plans assigned to you by your Business Owner.
                        </p>
                    </div>

                    <div class="p-4">
                        <input type="text" x-model="planSearch" placeholder="Search production plans..."
                            class="w-full max-w-md rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full table-fixed divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="w-[16%] px-3 py-2.5 text-left text-[11px] font-semibold uppercase text-gray-500">Plan</th>
                                    <th class="w-[11%] px-3 py-2.5 text-left text-[11px] font-semibold uppercase text-gray-500">Product
                                    </th>
                                    <th class="w-[8%] px-3 py-2.5 text-left text-[11px] font-semibold uppercase text-gray-500">Quantity
                                    </th>
                                    <th class="w-[9%] px-3 py-2.5 text-left text-[11px] font-semibold uppercase text-gray-500">Start Date
                                    </th>
                                    <th class="w-[10%] px-3 py-2.5 text-left text-[11px] font-semibold uppercase text-gray-500">Completion
                                    </th>
                                    <th class="w-[10%] px-3 py-2.5 text-left text-[11px] font-semibold uppercase text-gray-500">Status</th>
                                    <th class="w-[13%] px-3 py-2.5 text-left text-[11px] font-semibold uppercase text-gray-500">Progress</th>
                                    <th class="w-[23%] px-3 py-2.5 text-left text-[11px] font-semibold uppercase text-gray-500">Daily Output</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                <template x-for="plan in filteredPlans" :key="plan.id">
                                    <tr class="hover:bg-gray-50">
                                        <td class="break-words px-3 py-3">
                                            <p class="text-xs font-semibold text-gray-900" x-text="plan.plan_number || '—'">
                                            </p>
                                            <p class="mt-1 text-[11px] text-gray-500"
                                                x-text="plan.product_name || 'Production Plan'"></p>
                                        </td>
                                        <td class="break-words px-3 py-3 text-xs text-gray-700" x-text="plan.product_name || '—'"></td>
                                        <td class="px-3 py-3 text-xs text-gray-700"
                                            x-text="formatNumber(plan.planned_quantity)"></td>
                                        <td class="whitespace-nowrap px-3 py-3 text-xs text-gray-600" x-text="plan.start_date || '—'"></td>
                                        <td class="whitespace-nowrap px-3 py-3 text-xs text-gray-600"
                                            x-text="plan.expected_completion_date || '—'"></td>
                                        <td class="px-3 py-3">
                                            <span class="inline-flex whitespace-nowrap rounded-full bg-blue-50 px-2 py-1 text-[11px] font-semibold text-blue-700"
                                                x-text="formatStatus(plan.status)"></span>
                                        </td>
                                        <td class="px-3 py-3">
                                            <div class="min-w-0 space-y-1.5">
                                                <div class="flex items-center justify-between gap-1"><span class="text-[11px] text-gray-500" x-text="`${Number(plan.completed_quantity || 0).toLocaleString()} / ${Number(plan.planned_quantity || 0).toLocaleString()} pcs`"></span><span class="text-[11px] font-semibold text-gray-700" x-text="`${plan.progress || 0}%`"></span></div>
                                                <div class="h-2 overflow-hidden rounded-full bg-gray-100"><div class="h-full rounded-full bg-purple-600 transition-all" :style="`width: ${Math.min(100, Math.max(0, Number(plan.progress || 0)))}%`"></div></div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-3">
                                            <form method="POST" :action="@js(route('role.production-plans.daily-output', ['roleSlug' => request()->route('roleSlug'), 'plan' => '__PLAN__'])).replace('__PLAN__', plan.id)" class="flex items-center gap-1">
                                                @csrf
                                                <input type="date" name="work_date" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required class="w-28 min-w-0 rounded-lg border border-gray-200 px-1.5 py-1.5 text-[11px]">
                                                <input type="number" name="quantity_completed" min="1" required placeholder="Qty" class="w-14 min-w-0 rounded-lg border border-gray-200 px-1.5 py-1.5 text-[11px]">
                                                <button type="submit" class="rounded-lg bg-purple-700 px-2 py-1.5 text-[11px] font-semibold text-white hover:bg-purple-800">Save</button>
                                            </form>
                                        </td>
                                    </tr>
                                </template>

                                <tr x-show="filteredPlans.length === 0">
                                    <td colspan="8" class="px-6 py-14 text-center">
                                        <i class="fas fa-clipboard-list text-3xl text-purple-300"></i>
                                        <p class="mt-3 text-sm font-semibold text-gray-900">No production plans assigned</p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Your Business Owner's assigned plans will appear here.
                                        </p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- PRODUCTION TASKS --}}
                <div x-show="activeTab === 'tasks'" x-cloak>
                    <div
                        class="flex flex-col gap-4 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Production Tasks</h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Create and manage activities under your assigned production plans.
                            </p>
                        </div>

                        {{-- CREATE TASK BUTTON: ALWAYS ENABLED --}}
                        <button type="button" @click="openTaskModal()"
                            class="inline-flex items-center justify-center rounded-lg bg-purple-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-800">
                            <i class="fas fa-plus mr-2"></i>
                            Create Task
                        </button>
                    </div>

                    {{-- SEARCH AND FILTER --}}
                    <div class="flex flex-col gap-3 p-5 sm:flex-row">
                        <input type="text" x-model="search" placeholder="Search tasks..."
                            class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">

                        <select x-model="statusFilter"
                            class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            <option value="">All Statuses</option>
                            <option value="not_started">Not Started</option>
                            <option value="in_progress">In Progress</option>
                            <option value="on_hold">On Hold</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>

                    {{-- TASK TABLE --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Task</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Production Plan</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Priority
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Start
                                        Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Due Date
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Progress
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                <template x-for="task in filteredTasks" :key="task.id">
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            <p class="text-sm font-semibold text-gray-900" x-text="task.task_name"></p>
                                            <p class="mt-1 text-xs text-gray-500"
                                                x-text="task.task_type || 'Production task'"></p>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700"
                                            x-text="planName(task.production_plan_id)"></td>
                                        <td class="px-6 py-4">
                                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                                :class="priorityClass(task.priority)"
                                                x-text="formatPriority(task.priority)"></span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600" x-text="task.start_date || '—'"></td>
                                        <td class="px-6 py-4 text-sm text-gray-600" x-text="task.due_date || '—'"></td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="h-2 w-20 overflow-hidden rounded-full bg-gray-200">
                                                    <div class="h-full rounded-full bg-purple-600"
                                                        :style="`width: ${task.progress}%`"></div>
                                                </div>
                                                <span class="text-xs text-gray-600" x-text="`${task.progress}%`"></span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                                :class="statusClass(task.status)"
                                                x-text="formatStatus(task.status)"></span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button type="button" @click="openProgressModal(task)"
                                                class="rounded-lg border border-purple-200 px-3 py-2 text-xs font-semibold text-purple-700 hover:bg-purple-50">
                                                Update
                                            </button>
                                        </td>
                                    </tr>
                                </template>

                                <tr x-show="filteredTasks.length === 0">
                                    <td colspan="8" class="px-6 py-14 text-center">
                                        <i class="fas fa-tasks text-3xl text-purple-300"></i>
                                        <p class="mt-3 text-sm font-semibold text-gray-900">No production tasks found</p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Create a task under one of your assigned production plans.
                                        </p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- WORKFLOW NOTE --}}
            <div class="rounded-xl border border-purple-100 bg-purple-50 p-4">
                <div class="flex gap-3">
                    <i class="fas fa-info-circle mt-0.5 text-purple-700"></i>
                    <p class="text-sm text-purple-800">
                        Your Business Owner creates production plans and defines material requirements.
                        You manage the assigned production tasks and update their progress.
                    </p>
                </div>
            </div>
        </div>

        {{-- ================================================= --}}
        {{-- CREATE TASK MODAL --}}
        {{-- ================================================= --}}
        <div x-show="showTaskModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/60 p-4"
            @keydown.escape.window="closeTaskModal()">

            <div @click.outside="closeTaskModal()"
                class="my-6 w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">

                {{-- MODAL HEADER --}}
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Create Production Task</h2>
                        <p class="mt-1 text-sm text-gray-500">Add an activity to an assigned production plan.</p>
                    </div>

                    <button type="button" @click="closeTaskModal()"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form @submit.prevent="saveTask()" class="max-h-[75vh] space-y-6 overflow-y-auto p-6">

                    {{-- PRODUCTION PLAN --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                            Production Plan <span class="text-red-500">*</span>
                        </label>

                        <select x-model="taskForm.production_plan_id" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            <option value="">Select an assigned production plan</option>

                            <template x-for="plan in plans" :key="plan.id">
                                <option :value="String(plan.id)"
                                    x-text="`${plan.plan_number || 'Plan'} - ${plan.product_name || plan.plan_name || 'Production'}`">
                                </option>
                            </template>
                        </select>

                        <p x-show="plans.length === 0" class="mt-2 text-xs text-amber-700">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            No assigned plans are available. Your Business Owner must assign a plan before you can save a
                            task.
                        </p>

                        {{-- SELECTED PLAN PREVIEW --}}
                        <div x-show="selectedTaskPlan" class="mt-3 rounded-lg border border-purple-100 bg-purple-50 p-4">
                            <p class="text-xs font-medium text-purple-700">Selected Plan</p>
                            <p class="mt-1 text-sm font-bold text-gray-900"
                                x-text="selectedTaskPlan?.plan_number || 'Production Plan'"></p>
                            <p class="mt-1 text-sm text-gray-600"
                                x-text="selectedTaskPlan?.product_name || selectedTaskPlan?.plan_name || '—'"></p>
                        </div>
                    </div>

                    {{-- TASK INFORMATION --}}
                    <div class="border-t border-gray-100 pt-5">
                        <h3 class="mb-4 text-sm font-bold text-gray-900">Task Information</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Task Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" x-model="taskForm.task_name" required maxlength="180"
                                    placeholder="e.g. Cut fabric for production batch"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                        Task Category <span class="text-red-500">*</span>
                                    </label>
                                    <select x-model="taskForm.task_type" required
                                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                                        <option value="">Select category</option>
                                        <option value="preparation">Preparation</option>
                                        <option value="cutting">Fabric Cutting</option>
                                        <option value="sewing">Sewing</option>
                                        <option value="finishing">Finishing</option>
                                        <option value="quality_control">Quality Control</option>
                                        <option value="packaging">Packaging</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                        Priority <span class="text-red-500">*</span>
                                    </label>
                                    <select x-model="taskForm.priority" required
                                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                                        <option value="low">Low</option>
                                        <option value="normal">Normal</option>
                                        <option value="high">High</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">Description /
                                    Instructions</label>
                                <textarea x-model="taskForm.description" rows="3" maxlength="2000"
                                    placeholder="Describe the work and any important instructions..."
                                    class="w-full resize-y rounded-lg border border-gray-300 px-3 py-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100"></textarea>
                                <p class="mt-1 text-right text-xs text-gray-400"
                                    x-text="`${taskForm.description.length}/2000`"></p>
                            </div>
                        </div>
                    </div>

                    {{-- SCHEDULE --}}
                    <div class="border-t border-gray-100 pt-5">
                        <h3 class="mb-4 text-sm font-bold text-gray-900">Task Schedule</h3>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Start Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" x-model="taskForm.start_date" :min="todayDate()"
                                    @change="onTaskStartDateChange()" required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Due Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" x-model="taskForm.due_date"
                                    :min="taskForm.start_date || todayDate()" required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            </div>
                        </div>

                        <p class="mt-3 rounded-lg bg-blue-50 p-3 text-xs text-blue-800">
                            <i class="fas fa-info-circle mr-1"></i>
                            The due date must be on or after the start date.
                        </p>
                    </div>

                    {{-- FORM BUTTONS --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                        <button type="button" @click="closeTaskModal()"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>

                        {{-- Not disabled: validation happens when submitting --}}
                        <button type="submit"
                            class="rounded-lg bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">
                            <i class="fas fa-plus mr-2"></i>Create Task
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ================================================= --}}
        {{-- UPDATE TASK PROGRESS MODAL --}}
        {{-- ================================================= --}}
        <div x-show="showProgressModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/60 p-4"
            @keydown.escape.window="closeProgressModal()">

            <div @click.outside="closeProgressModal()"
                class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">

                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Update Task Progress</h2>
                        <p class="mt-1 text-sm text-gray-500">Update the progress and status of this task.</p>
                    </div>
                    <button type="button" @click="closeProgressModal()"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form @submit.prevent="saveProgress()" class="space-y-5 p-6">
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs text-gray-500">Task</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900" x-text="selectedTask?.task_name || '—'"></p>
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-700">Progress</label>
                            <span class="text-sm font-bold text-purple-700" x-text="progressForm.progress + '%'"></span>
                        </div>
                        <input type="range" min="0" max="100" step="5"
                            x-model.number="progressForm.progress" class="w-full accent-purple-700">
                        <div class="flex justify-between text-xs text-gray-400">
                            <span>0%</span><span>50%</span><span>100%</span>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Status</label>
                        <select x-model="progressForm.status"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            <option value="not_started">Not Started</option>
                            <option value="in_progress">In Progress</option>
                            <option value="on_hold">On Hold</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                        <button type="button" @click="closeProgressModal()"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-lg bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- NOTIFICATION --}}
        <div x-show="notification.show" x-cloak x-transition
            class="fixed bottom-5 right-5 z-[60] max-w-sm rounded-lg px-5 py-3 text-sm font-medium text-white shadow-lg"
            :class="notification.type === 'error' ? 'bg-red-600' : 'bg-gray-900'" x-text="notification.message">
        </div>
    </div>

    <script>
        function productionManagementPage() {
            return {
                activeTab: 'plans',

                plans: @js($plans ?? []),
                tasks: [],

                planSearch: '',
                search: '',
                statusFilter: '',

                showTaskModal: false,
                showProgressModal: false,

                selectedTask: null,

                taskForm: {
                    production_plan_id: '',
                    task_name: '',
                    task_type: '',
                    priority: 'normal',
                    description: '',
                    start_date: '',
                    due_date: '',
                },

                progressForm: {
                    progress: 0,
                    status: 'not_started',
                },

                notification: {
                    show: false,
                    message: '',
                    type: 'success',
                },

                get summaryCards() {
                    return [{
                            label: 'Assigned Plans',
                            value: this.plans.length,
                            description: 'Plans assigned by Business Owner',
                            icon: 'fas fa-clipboard-list'
                        },
                        {
                            label: 'Total Tasks',
                            value: this.tasks.length,
                            description: 'Tasks under assigned plans',
                            icon: 'fas fa-tasks'
                        },
                        {
                            label: 'In Progress',
                            value: this.countTasks('in_progress'),
                            description: 'Currently being worked on',
                            icon: 'fas fa-spinner'
                        },
                        {
                            label: 'Completed Tasks',
                            value: this.countTasks('completed'),
                            description: 'Tasks marked as completed',
                            icon: 'fas fa-check-circle'
                        }
                    ];
                },

                get filteredPlans() {
                    const keyword = this.planSearch.toLowerCase().trim();

                    return this.plans.filter(plan =>
                        (plan.plan_number || '').toLowerCase().includes(keyword) ||
                        (plan.product_name || '').toLowerCase().includes(keyword) ||
                        (plan.product_name || '').toLowerCase().includes(keyword)
                    );
                },

                get filteredTasks() {
                    const keyword = this.search.toLowerCase().trim();

                    return this.tasks.filter(task => {
                        const matchesSearch =
                            (task.task_name || '').toLowerCase().includes(keyword) ||
                            (task.description || '').toLowerCase().includes(keyword);

                        const matchesStatus = !this.statusFilter || task.status === this.statusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                get selectedTaskPlan() {
                    return this.plans.find(plan =>
                        String(plan.id) === String(this.taskForm.production_plan_id)
                    ) || null;
                },

                todayDate() {
                    const today = new Date();
                    const year = today.getFullYear();
                    const month = String(today.getMonth() + 1).padStart(2, '0');
                    const day = String(today.getDate()).padStart(2, '0');

                    return `${year}-${month}-${day}`;
                },

                countTasks(status) {
                    return this.tasks.filter(task => task.status === status).length;
                },

                formatNumber(value) {
                    if (value === null || value === undefined || value === '') {
                        return '—';
                    }

                    const number = Number(value);
                    return Number.isFinite(number) ? number.toLocaleString() : '—';
                },

                formatStatus(status) {
                    const labels = {
                        scheduled: 'Scheduled',
                        not_started: 'Not Started',
                        in_progress: 'In Progress',
                        completed: 'Completed',
                        on_hold: 'On Hold',
                        pending: 'Pending',
                    };

                    return labels[status] || 'Not Set';
                },

                statusClass(status) {
                    const classes = {
                        pending: 'bg-yellow-100 text-yellow-800',
                        not_started: 'bg-gray-100 text-gray-700',
                        in_progress: 'bg-blue-100 text-blue-800',
                        completed: 'bg-green-100 text-green-800',
                        on_hold: 'bg-orange-100 text-orange-800',
                    };

                    return classes[status] || 'bg-gray-100 text-gray-700';
                },

                formatPriority(priority) {
                    const labels = {
                        low: 'Low',
                        normal: 'Normal',
                        high: 'High',
                        urgent: 'Urgent',
                    };

                    return labels[priority] || 'Normal';
                },

                priorityClass(priority) {
                    const classes = {
                        low: 'bg-gray-100 text-gray-700',
                        normal: 'bg-blue-100 text-blue-700',
                        high: 'bg-orange-100 text-orange-700',
                        urgent: 'bg-red-100 text-red-700',
                    };

                    return classes[priority] || classes.normal;
                },

                planName(planId) {
                    const plan = this.plans.find(item =>
                        String(item.id) === String(planId)
                    );

                    return plan ? (plan.plan_number || plan.product_name || 'Production Plan') : '—';
                },

                openTaskModal() {
                    this.resetTaskForm();
                    this.showTaskModal = true;
                },

                closeTaskModal() {
                    this.showTaskModal = false;
                    this.resetTaskForm();
                },

                resetTaskForm() {
                    this.taskForm = {
                        production_plan_id: '',
                        task_name: '',
                        task_type: '',
                        priority: 'normal',
                        description: '',
                        start_date: '',
                        due_date: '',
                    };
                },

                onTaskStartDateChange() {
                    if (
                        this.taskForm.start_date &&
                        this.taskForm.due_date &&
                        this.taskForm.due_date < this.taskForm.start_date
                    ) {
                        this.taskForm.due_date = '';
                        this.notify('Due date must be on or after the start date.', 'error');
                    }
                },

                saveTask() {
                    const today = this.todayDate();

                    if (this.plans.length === 0) {
                        this.notify('You need an assigned production plan before creating a task.', 'error');
                        return;
                    }

                    if (!this.taskForm.production_plan_id) {
                        this.notify('Please select a production plan.', 'error');
                        return;
                    }

                    const plan = this.plans.find(item =>
                        String(item.id) === String(this.taskForm.production_plan_id)
                    );

                    if (!plan) {
                        this.notify('Please select a valid production plan.', 'error');
                        return;
                    }

                    if (!this.taskForm.task_name.trim()) {
                        this.notify('Please enter a task name.', 'error');
                        return;
                    }

                    if (!this.taskForm.task_type) {
                        this.notify('Please select a task category.', 'error');
                        return;
                    }

                    if (!this.taskForm.start_date || !this.taskForm.due_date) {
                        this.notify('Please select both dates.', 'error');
                        return;
                    }

                    if (this.taskForm.start_date < today) {
                        this.notify('Start date cannot be earlier than today.', 'error');
                        return;
                    }

                    if (this.taskForm.due_date < this.taskForm.start_date) {
                        this.notify('Due date cannot be earlier than start date.', 'error');
                        return;
                    }

                    // Temporary browser-side demonstration only.
                    // This does not save the task to MySQL.
                    this.tasks.push({
                        id: Date.now(),
                        production_plan_id: this.taskForm.production_plan_id,
                        task_name: this.taskForm.task_name.trim(),
                        task_type: this.taskForm.task_type,
                        priority: this.taskForm.priority,
                        description: this.taskForm.description.trim(),
                        start_date: this.taskForm.start_date,
                        due_date: this.taskForm.due_date,
                        progress: 0,
                        status: 'not_started',
                    });

                    this.activeTab = 'tasks';
                    this.closeTaskModal();
                    this.notify('Task added to the page. Database saving is not connected yet.');
                },

                openProgressModal(task) {
                    this.selectedTask = task;

                    this.progressForm = {
                        progress: Number(task.progress || 0),
                        status: task.status || 'not_started',
                    };

                    this.showProgressModal = true;
                },

                closeProgressModal() {
                    this.showProgressModal = false;
                    this.selectedTask = null;
                },

                saveProgress() {
                    if (!this.selectedTask) return;

                    const progress = Math.min(
                        100,
                        Math.max(0, Number(this.progressForm.progress))
                    );

                    let status = this.progressForm.status;

                    if (progress === 100) {
                        status = 'completed';
                    } else if (status === 'completed') {
                        status = progress > 0 ? 'in_progress' : 'not_started';
                    } else if (progress > 0 && status === 'not_started') {
                        status = 'in_progress';
                    }

                    this.selectedTask.progress = progress;
                    this.selectedTask.status = status;

                    this.closeProgressModal();
                    this.notify('Task progress updated on the page. Database saving is not connected yet.');
                },

                notify(message, type = 'success') {
                    this.notification.message = message;
                    this.notification.type = type;
                    this.notification.show = true;

                    setTimeout(() => {
                        this.notification.show = false;
                    }, 3500);
                },
            };
        }
    </script>
@endsection
