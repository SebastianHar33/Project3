<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * 初始化方法
     */
    public function initialize(): void
    {
        parent::initialize();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        // Check if user is logged in
        if (!$this->request->getSession()->read('Admin.User')) {
            $this->Flash->error(__('Please login to access this page.'));
            return $this->redirect(['action' => 'login']);
        }
        
        $query = $this->Users->find();
        $users = $this->paginate($query);

        $this->set(compact('users'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        // Check if user is logged in
        if (!$this->request->getSession()->read('Admin.User')) {
            $this->Flash->error(__('Please login to access this page.'));
            return $this->redirect(['action' => 'login']);
        }
        
        $user = $this->Users->get($id, ['contain' => []]);
        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        // Check if user is logged in
        if (!$this->request->getSession()->read('Admin.User')) {
            $this->Flash->error(__('Please login to access this page.'));
            return $this->redirect(['action' => 'login']);
        }
        
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        // Check if user is logged in
        if (!$this->request->getSession()->read('Admin.User')) {
            $this->Flash->error(__('Please login to access this page.'));
            return $this->redirect(['action' => 'login']);
        }
        
        $user = $this->Users->get($id, ['contain' => []]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        // Check if user is logged in
        if (!$this->request->getSession()->read('Admin.User')) {
            $this->Flash->error(__('Please login to access this page.'));
            return $this->redirect(['action' => 'login']);
        }
        
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * 用户登录方法
     *
     * @return \Cake\Http\Response|null|void
     */
    public function login()
    {
        $this->viewBuilder()->setLayout('auth');
        
        // 如果用户已登录，重定向到首页
        if ($this->request->getSession()->check('Admin.User')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }
        
        if ($this->request->is('post')) {
            $email = $this->request->getData('email');
            $password = $this->request->getData('password');
            
            // 查找用户
            $user = $this->Users->find()
                ->where(['email' => $email])
                ->first();
            
            if ($user && password_verify($password, $user->password)) {
                // 登录成功，设置session
                $this->request->getSession()->write('Admin.User', [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]);
                
                $this->Flash->success(__('Login successful.'));
                
                return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
            } else {
                $this->Flash->error(__('Invalid email or password, please try again.'));
            }
        }
    }

    /**
     * 用户注册方法
     *
     * @return \Cake\Http\Response|null|void
     */
    public function register()
    {
        $this->viewBuilder()->setLayout('auth');
        
        $user = $this->Users->newEmptyEntity();
        
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            // 验证两次密码是否一致
            if ($data['password'] !== $data['confirm_password']) {
                $this->Flash->error(__('Passwords do not match.'));
                return;
            }
            
            // 哈希密码
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            
            // 移除确认密码字段
            unset($data['confirm_password']);
            
            $user = $this->Users->patchEntity($user, $data);
            
            if ($this->Users->save($user)) {
                $this->Flash->success(__('Registration successful. You can now log in.'));
                return $this->redirect(['action' => 'login']);
            } else {
                $this->Flash->error(__('Registration failed. Please try again.'));
            }
        }
        
        $this->set(compact('user'));
    }

    /**
     * 忘记密码
     *
     * @return \Cake\Http\Response|null|void
     */
    public function forgotPassword()
    {
        $this->viewBuilder()->setLayout('auth');
        
        if ($this->request->is('post')) {
            $email = $this->request->getData('email');
            $username = $this->request->getData('username');
            $password = $this->request->getData('password');
            $confirmPassword = $this->request->getData('confirm_password');
            
            // 验证两次密码是否一致
            if ($password !== $confirmPassword) {
                $this->Flash->error(__('Passwords do not match.'));
                return;
            }
            
            // 查找匹配的用户（同时匹配邮箱和用户名）
            $user = $this->Users->find()
                ->where(['email' => $email, 'name' => $username])
                ->first();
            
            if ($user) {
                // 更新用户密码
                $user->password = password_hash($password, PASSWORD_DEFAULT);
                
                if ($this->Users->save($user)) {
                    $this->Flash->success(__('Your password has been reset. You can now log in with your new password.'));
                    return $this->redirect(['action' => 'login']);
                } else {
                    $this->Flash->error(__('Unable to reset your password. Please try again.'));
                }
            } else {
                $this->Flash->error(__('No user found with that email and username combination.'));
            }
        }
    }

    /**
     * 重置密码方法--drop
     *
     * @return \Cake\Http\Response|null|void
     */
    public function resetPassword($token = null)
    {
        $this->viewBuilder()->setLayout('auth');
        
        if (!$token) {
            $this->Flash->error(__('Invalid password reset link.'));
            return $this->redirect(['action' => 'login']);
        }
        
        // 验证令牌
        $resetInfo = $this->request->getSession()->read('PasswordReset');
        
        if (!$resetInfo || $resetInfo['token'] !== $token || time() > $resetInfo['expires']) {
            $this->Flash->error(__('The password reset link has expired or is invalid.'));
            return $this->redirect(['action' => 'login']);
        }
        
        if ($this->request->is(['post', 'put'])) {
            $password = $this->request->getData('password');
            $confirmPassword = $this->request->getData('confirm_password');
            
            if ($password !== $confirmPassword) {
                $this->Flash->error(__('Passwords do not match.'));
                return;
            }
            
            $user = $this->Users->get($resetInfo['user_id']);
            $user->password = password_hash($password, PASSWORD_DEFAULT);
            
            if ($this->Users->save($user)) {
                // 清除会话中的重置信息
                $this->request->getSession()->delete('PasswordReset');
                $this->Flash->success(__('Your password has been reset. You can now log in with your new password.'));
                return $this->redirect(['action' => 'login']);
            } else {
                $this->Flash->error(__('Unable to reset your password. Please try again.'));
            }
        }
        
        $this->set(compact('token'));
    }

    /**
     * 用户登出方法
     *
     * @return \Cake\Http\Response|null
     */
    public function logout()
    {
        // 清除用户session
        $this->request->getSession()->delete('Admin.User');
        $this->Flash->success(__('You have been successfully logged out.'));
        return $this->redirect(['action' => 'login']);
    }

    /**
     * 用户个人资料
     *
     * @return \Cake\Http\Response|null|void
     */
    public function profile()
    {
        // 检查用户是否登录
        if (!$this->request->getSession()->check('Admin.User')) {
            $this->Flash->error(__('You must be logged in to view your profile.'));
            return $this->redirect(['action' => 'login']);
        }
        
        // 获取当前登录用户的ID
        $userId = $this->request->getSession()->read('Admin.User.id');
        $user = $this->Users->get($userId);
        
        if ($this->request->is(['post', 'put'])) {
            // 不允许修改邮箱，因为它是登录凭证
            $data = $this->request->getData();
            
            // 如果提供了新密码，则更新密码
            if (!empty($data['password'])) {
                if ($data['password'] !== $data['confirm_password']) {
                    $this->Flash->error(__('Passwords do not match.'));
                    return;
                }
                
                // 哈希新密码
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            } else {
                // 如果没有提供新密码，保留原密码
                unset($data['password']);
            }
            
            // 移除确认密码字段
            unset($data['confirm_password']);
            
            $user = $this->Users->patchEntity($user, $data);
            
            if ($this->Users->save($user)) {
                // 更新会话中的用户信息
                $this->request->getSession()->write('Admin.User.name', $user->name);
                
                $this->Flash->success(__('Your profile has been updated.'));
                return $this->redirect(['action' => 'profile']);
            } else {
                $this->Flash->error(__('Unable to update your profile. Please try again.'));
            }
        }
        
        $this->set(compact('user'));
    }
}
