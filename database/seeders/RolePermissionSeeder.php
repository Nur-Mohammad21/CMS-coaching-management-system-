<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $super_admin = Role::create(['name' => 'Super_Admin']);
        Role::create(['name' => 'Teacher']);
        Role::create(['name' => 'Official']);

        $all_permissions = [
           
            [
                'module' => 'Add New Course',
                'permissions' => [
                    'Course.Create',
                ]
            ],
            [
                'module' => 'Course Setup',
                'permissions' => [
                    'Course.Details',

                ]
            ],
            [
                'module' => ' Add / Edit Book Shop',
                'permissions' => [
                    'Add.Book',
                ]
            ],
            [
                'module' => 'Make Question',
                'permissions' => [
                    'Question.Create',
                ]
            ],
          
            
            [
                'module' => 'Edit Course Content',
                'permissions' => [
                    'Edit.Course',
                  
                ]
            ],
            [
                'module' => 'Preview Course',
                'permissions' => [
                    'Preview.Course'
                ]
            ],
            [
                'module' => 'Class Attendance Dashboard',
                'permissions' => [
                    'Attendance.Dashboard',
                ]
            ],
            [
                'module' => 'Course Result Dashboard',
                'permissions' => [
                    'Course.Result.Dashboard'
                ]
            ],
            [
                'module' => 'Free Exam Result',
                'permissions' => [
                    'Free.Exam.Result.Dashboard'
                ]
            ],

            [
                'module' => 'Reply Class Comments',
                'permissions' => [
                    'Reply.Class.Comments'
                ]
            ],
            [
                'module' => 'Complain Box',
                'permissions' => [
                    'Complain.Show',
                ]
            ],
            [
                'module' => 'Transfer Student',
                'permissions' => [
                    'Transfer.Student',
                    
                ]
            ],
            [
                'module' => 'Community Post',
                'permissions' => [
                    'Post.Create',
                ]
            ],
            [
                'module' => 'Download Student Database',
                'permissions' => [
                    'Download.Student.Database',
                ]
            ],
            [
                'module' => 'Publish Course',
                'permissions' => [
                    'Publish.Course',

                ]
            ],
            [
                'module' => 'Change Course Fee',
                'permissions' => [
                    'Change.Course.Fee',
                ]
            ],
            [
                'module' => 'Add Student Manually',
                'permissions' => [
                    'Add.Student.Manually',
                ]
            ],
            [
                'module' => 'Generate Discount Card',
                'permissions' => [
                    'Discount.Create',
                
                ]
            ],
            [
                'module' => 'Go To Live Video Class',
                'permissions' => [
                    'Live.Go_To_Live',
                ]
            ],
            [
                'module' => 'Set Live Timing With Date',
                'permissions' => [
                    'Set.Live.Timing.With.Date',
                ]
            ],
            [
                'module' => 'Facebook Group Live',
                'permissions' => [
                    'Facebook.Group.Live',
                ]
            ],
            [
                'module' => 'FB Group Access Code',
                'permissions' => [
                    'FB.Group.Access.Code',
                ]
            ],
            [
                'module' => 'Push Notification',
                'permissions' => [
                    'Push.Notification',
                ]
            ], [
                'module' => 'Contact Message',
                'permissions' => [
                    'Contact.Message',
                ]
            ],
            [
                'module' => 'Faq',
                'permissions' => [
                    'Faq.Create',
                ]
            ],
            [
                'module' => 'Tutorial',
                'permissions' => [
                    'Tutorial',
                ]
            ],
            [
                'module' => 'Archive Course',
                'permissions' => [
                    'Archive.Course',
                ]
            ],
            [
                'module' => 'Course Rating',
                'permissions' => [
                    'Course.Rating',
                ]
            ],
        ];

        foreach ($all_permissions as $permissions) {
            $module = $permissions['module'];
            foreach ($permissions['permissions'] as $permission) {
                $storePermission = Permission::create([
                    'name' => $permission,
                    'module' => $module,
                ]);
                $super_admin->givePermissionTo($storePermission);
                $storePermission->assignRole($super_admin);
            }
        }
        $admin = User::where('type', 'super_admin')->first();
        $admin->assignRole($super_admin);
    }
}
