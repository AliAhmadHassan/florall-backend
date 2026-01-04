<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\Controller\Component;
use App\Controller\Component\images;

/**
 * Pages Controller
 *
 * @property \App\Model\Table\PagesTable $Pages
 */
class PagesController extends AppController
{
	/**
	
	* Displays a view
	
	*
	
	* @param array ...$path Path segments.
	
	* @return \Cake\Http\Response|null
	
	* @throws \Cake\Network\Exception\ForbiddenException When a directory traversal attempt.
	
	* @throws \Cake\Network\Exception\NotFoundException When the view file could not
	
	*   be found or \Cake\View\Exception\MissingTemplateException in debug mode.
	
	*/
	
	public function display(...$path)
	
	{
		
		$count = count($path);
		
		if (!$count) {
			
			return $this->redirect('/');
			
		}
		
		if (in_array('..', $path, true) || in_array('.', $path, true)) {
			
			throw new ForbiddenException();
			
		}
		
		$page = $subpage = null;
		
		
		
		if (!empty($path[0])) {
			
			$page = $path[0];
			
		}
		
		if (!empty($path[1])) {
			
			$subpage = $path[1];
			
		}
		
		$this->set(compact('page', 'subpage'));
		
		
		
		try {
			
			$this->render(implode('/', $path));
			
		} catch (MissingTemplateException $exception) {
			
			if (Configure::read('debug')) {
				
				throw $exception;
				
			}
			
			throw new NotFoundException();
			
		}
		
	}
	
	/**
	 * Index method
	 *
	 * @return \Cake\Network\Response|null
	 */
	public function index()
	{
		$this->paginate = [
				'contain' => ['Users']
		];
		$pages = $this->paginate($this->Pages);
		
		$this->set(compact('pages'));
		$this->set('_serialize', ['pages']);
	}
	
	/**
	 * View method
	 *
	 * @param string|null $id Page id.
	 * @return \Cake\Network\Response|null
	 * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
	 */
	public function view($id = null)
	{
		$page = $this->Pages->get($id, [
				'contain' => ['Users', 'Activities', 'CommentsFeeds', 'CommentsShares', 'Complaints', 'Contacts', 'Feeds', 'FeedsFourDays', 'FeedsThreeDays', 'FeedsToday', 'FeedsTwoDays', 'FeedsYesterday', 'Follows', 'Invites', 'LikesFeeds', 'LikesPanelPhotos', 'LikesPanels', 'LikesShares', 'Panels', 'Shares', 'Stories']
		]);
		
		$this->set('page', $page);
		$this->set('_serialize', ['page']);
	}
	
	public function getByPageId_Entity($id = null)
	{
	    $page = $this->Pages->get($id);
	        return $page;
	    
	}
	
	public function getByPageId($id = null)
	{
		$pageAux = $this->Pages->get($id);
		$page = array();
		$page["id"] = $pageAux->id;
		$page["user_id"] = $pageAux->user_id;
		$page["name"] = $pageAux->name;
		$page["photo_patch"] = $pageAux->photo_patch;
		$page["privacity"] = $pageAux->privacity;
		$page["businesses"] = $pageAux->businesses;
		$page["created"] = $pageAux->created;
		$page["modified"] = $pageAux->modified;
		$page["textpage"] = $pageAux->textpage;
		$page["IAmFollowing"] = (new FollowsController())->countByIAmFollowing($pageAux->id);
		$page["IAmBeingfollowed"] = (new FollowsController())->countByIAmBeingfollowed($pageAux->id);
		
		$user = (new UsersController())->getById_Entity($pageAux->user_id);
		$page["user"] = $user;
		
		
		
		if($this->returnAPI){
		    $this->set(compact('page'));
		    $this->set('_serialize', ['page']);
		}else{
		    return $page;
		}
	}
	
	public function getByUserIdReturn($id = null)
	{
		$pages = $this->Pages->find('all', array('conditions' => ['user_id' => $id]));
		
		    return $pages;
		
	}
	
	public function getByFollow($id = null)
	{
		$page = $this->Pages->get($id);
		$userFollow = array();
		
		$userFollow["UserId"] = $page->id;
		$userFollow["Following"] = (new FollowsController())->countByIAmFollowing($page->id);
		$userFollow["Followed"] = (new FollowsController())->countByIAmBeingfollowed($page->id);
		
		
		
		
		$this->set(compact('userFollow'));
		$this->set('_serialize', ['userFollow']);
	}
	
	public function getByNameReturn($id = null)
	{
		$pages= $this->Pages->find('all', array('conditions' => ['name' => $id]));
		
		    return $pages;
		
	}
		
	public function getByUserId($id = null)
	{
		$pages= $this->Pages->find('all', array('conditions' => ['user_id' => $id]));
		
		$this->set(compact('pages'));
		$this->set('_serialize', ['pages']);
	}
	
	public function addWithEntity($pageAux = null){
		$page = $pageAux;
		if ($this->request->is('post')) {
			
			if($page->photo_patch != "")
				$page->photo_patch = (new images())->save($page->photo_patch);
				
				if ($this->Pages->save($page)) {
					if($this->returnAPI){
						$this->sucesso= true;
						$this->idPK = $page->id;
						return;
					}
					else{
						$this->Flash->success(__('The page has been saved.'));
						return $this->redirect(['action' => 'index']);
					}
				}
				if($this->returnAPI){
					$this->sucesso= false;
					return;
				}
				else{
					$this->Flash->error(__('The page could not be saved. Please, try again.'));
				}
		}
		$users = $this->Pages->Users->find('list', ['limit' => 200]);
		$this->set(compact('page', 'users'));
		$this->set('_serialize', ['page']);
	}
	
	/**
	 * Add method
	 *
	 * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
	 */
	public function add()
	{
		$page = $this->Pages->newEntity();
		$page = $this->Pages->patchEntity($page, $this->request->getData());
		$this->addWithEntity($page);
	}
	
	public function addWithUserId($id = null){
		$page = $this->Pages->newEntity();
		$page->businesses = false;
		$page->name = 'Default';
		$page->privacity = false;
		$page->user_id = $id;
		$this->addWithEntity($page);
	}
	
	/**
	 * Edit method
	 *
	 * @param string|null $id Page id.
	 * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
	 * @throws \Cake\Network\Exception\NotFoundException When record not found.
	 */
	public function edit($id = null)
	{
		$page = $this->Pages->get($id, [
				'contain' => []
		]);
		
		if ($this->request->is(['patch', 'post', 'put'])) {
			$page = $this->Pages->patchEntity($page, $this->request->getData());
			
			if($page->photo_patch != "")
			     $page->photo_patch = (new images())->save($page->photo_patch);
			
			if ($this->Pages->save($page)) {
				
				if($this->returnAPI){
					$this->sucesso= true;
					$this->idPK = $page->id;
					return;
				}
				else{
					$this->Flash->success(__('The page has been saved.'));
					return $this->redirect(['action' => 'index']);
				}
			}
			if($this->returnAPI){
				$this->sucesso= false;
				return;
			}
			else{
				$this->Flash->error(__('The page could not be saved. Please, try again.'));
			}
		}
		$users = $this->Pages->Users->find('list', ['limit' => 200]);
		$this->set(compact('page', 'users'));
		$this->set('_serialize', ['page']);
	}
	
	public function save()
	{
	    try {
	        
	    } catch (Exception $e) {
	        
	    }
	    
	    
		$HttpJsonResult = array();
		if ($this->request->is(['patch', 'post', 'put'])) {

			$id = $this->request->getData()['id'];
			
			if($id> 0){
				$this->edit($id);
			}
			else{
				$this->add();
			}
			
			if($this->sucesso == true){
				$HttpJsonResult['status'] = 1;
				$HttpJsonResult['msg'] = 'The page has been saved.';
				$HttpJsonResult['pk'] = $this->idPK;
			}
			else{
				$HttpJsonResult['status'] = 0;
				$HttpJsonResult['msg'] = 'The page could not be saved. Please, try again.';
				$HttpJsonResult['pk'] = 0;
			}
		}
		$this->set(compact('HttpJsonResult'));
		$this->set('_serialize', ['HttpJsonResult']);
	}
	
	/**
	 * Delete method
	 *
	 * @param string|null $id Page id.
	 * @return \Cake\Network\Response|null Redirects to index.
	 * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
	 */
	public function delete($id = null)
	{
		$this->request->allowMethod(['post', 'delete']);
		$page = $this->Pages->get($id);
		if ($this->Pages->delete($page)) {
			$this->Flash->success(__('The page has been deleted.'));
		} else {
			$this->Flash->error(__('The page could not be deleted. Please, try again.'));
		}
		
		return $this->redirect(['action' => 'index']);
	}
}
