<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Activities Controller
 *
 * @property \App\Model\Table\ActivitiesTable $Activities
 */
class ActivitiesController extends AppController
{

	public function addActivitieObject($page_id = null, $userof_id = null, $object_id = null, $type_id = null)
	{
		$act = $this->Activities->newEntity();

		$act->user_id = $userof_id;
		$act->page_id = $page_id;
		$act->activitiesType_id = $type_id;
		$act->created = date('Y-m-d H:i:s');
		$act->modified = date('Y-m-d H:i:s');
		$act->visualized = 0;
		$act->object_reference = $object_id;

		$this->Activities->save($act);
	}

	
	/**
	 * Index method
	 *
	 * @return \Cake\Network\Response|null
	 */
	public function index()
	{
		$this->paginate = [
				'contain' => ['Pages', 'ActivitiesTypes']
		];
		$activities = $this->paginate($this->Activities);
		
		$this->set(compact('activities'));
		$this->set('_serialize', ['activities']);
	}
	
	/**
	 * View method
	 *
	 * @param string|null $id Activity id.
	 * @return \Cake\Network\Response|null
	 * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
	 */
	public function view($id = null)
	{
		$activity = $this->Activities->get($id, [
				'contain' => ['Pages', 'ActivitiesTypes']
		]);
		
		$this->set('activity', $activity);
		$this->set('_serialize', ['activity']);
	}
	
	public function getByPageId($id = null)
	{
		$activities= $this->Activities->find('all', array(
				'conditions' => array(
				    'page_id' => $id
				),
				'order' => 'id'
		));
		
		$this->set(compact('activities'));
		$this->set('_serialize', ['activities']);
	}
	
	public function getByPageIdNotVisualized($id = null)
	{
	    $activitiesAux= $this->Activities->find('all', array(
	        'conditions' => array(
	            'page_id' => $id,
				 'visualized = 0'
	        ),
	        'order' => 'id'
	    ));
	    
	    $activities = array();
	    
	    foreach ($activitiesAux as $aux){

	        $activity = $this->Activities->get($aux->id, [
	            'contain' => []
	        ]);

	        $activity->visualized = 1;
	        $this->Activities->save($activity);
	        
	        $temp = array();
	        $temp["activitiesType_id"] = $activity->activitiesType_id;
	        $temp["created"] = $activity->created;
	        $temp["id"] = $activity->id;
	        $temp["modified"] = $activity->modified;
	        $temp["page_id"] = $activity->page_id;
	        $temp["user_id"] = $activity->user_id;
	        $temp["visualized"] = $activity->visualized;
	        
	        $page = (new PagesController())->getByPageId_Entity($activity->user_id);
	        
	        if($page->name == "Default"){
	            $users = (new UsersController())->getById_Entity($page->user_id);
	            $temp["name"] = $users->name;
	            $temp["type"] = "user";
	        }
	        else{
	            $temp["name"] = $page->name;
	            $temp["type"] = "page";
	        }
	        
	        $activities[] = $temp;
	    }
	    
	    $this->set(compact('activities'));
	    $this->set('_serialize', ['activities']);
	}
	
	
	public function getByActivitiesTypeId($id = null)
	{
		$activities= $this->Activities->find('all', array(
				'conditions' => ['activitiesType' => $id],
				'order' => 'id'
		));
		
		$this->set(compact('activities'));
		$this->set('_serialize', ['activities']);
	}
	
	
	public function getByUserOfId($id = null)
	{
		$activities= $this->Activities->find('all', array(
				'conditions' => array(
				    'userof_id' => $id,
				    'visualized = 0'
				),
				'order' => 'id'
		));
		
		$this->set(compact('activities'));
		$this->set('_serialize', ['activities']);
	}
	
	public function getByUserOfIdNotVisualized($id = null)
	{
	    $activities= $this->Activities->find('all', array(
	        'conditions' => array(
	            'userof_id' => $id,
	            'visualized = 0'
	        ),
	        'order' => 'id'
	    ));
	    
	    $this->set(compact('activities'));
	    $this->set('_serialize', ['activities']);
	}
	
	/**
	 * Add method
	 *
	 * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
	 */
	public function add()
	{
		$activity = $this->Activities->newEntity();
		if ($this->request->is('post')) {
			$activity = $this->Activities->patchEntity($activity, $this->request->getData());
			if ($this->Activities->save($activity)) {
				if($this->returnAPI){
					$this->sucesso= true;
					$this->idPK = $activity->id;
					return;
				}
				else{
					$this->Flash->success(__('The activity has been saved.'));
					return $this->redirect(['action' => 'index']);
				}
			}
			if($this->returnAPI){
				$this->sucesso= false;
				return;
			}
			else{
				$this->Flash->error(__('The activity could not be saved. Please, try again.'));
			}
		}
		$pages = $this->Activities->Pages->find('list', ['limit' => 200]);
		$activitiesTypes = $this->Activities->ActivitiesTypes->find('list', ['limit' => 200]);
		$this->set(compact('activity', 'pages', 'activitiesTypes'));
		$this->set('_serialize', ['activity']);
	}
	
	/**
	 * Edit method
	 *
	 * @param string|null $id Activity id.
	 * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
	 * @throws \Cake\Network\Exception\NotFoundException When record not found.
	 */
	public function edit($id = null)
	{
		$activity = $this->Activities->get($id, [
				'contain' => []
		]);
		if ($this->request->is(['patch', 'post', 'put'])) {
			$activity = $this->Activities->patchEntity($activity, $this->request->getData());
			if ($this->Activities->save($activity)) {
				if($this->returnAPI){
					$this->sucesso= true;
					$this->idPK = $activity->id;
					return;
				}
				else{
					$this->Flash->success(__('The activity has been saved.'));
					return $this->redirect(['action' => 'index']);
				}
			}
			if($this->returnAPI){
				$this->sucesso= false;
				return;
			}
			else{
				$this->Flash->error(__('The activity could not be saved. Please, try again.'));
			}
		}
		$pages = $this->Activities->Pages->find('list', ['limit' => 200]);
		$activitiesTypes = $this->Activities->ActivitiesTypes->find('list', ['limit' => 200]);
		$this->set(compact('activity', 'pages', 'activitiesTypes'));
		$this->set('_serialize', ['activity']);
	}
	
	public function save()
	{
		
		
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
				$HttpJsonResult['msg'] = 'The complaint has been saved.';
				$HttpJsonResult['pk'] = $this->idPK;
			}
			else{
				$HttpJsonResult['status'] = 0;
				$HttpJsonResult['msg'] = 'The activity could not be saved. Please, try again.';
				$HttpJsonResult['pk'] = 0;
			}
		}
		$this->set(compact('HttpJsonResult'));
		$this->set('_serialize', ['HttpJsonResult']);
	}
	
	/**
	 * Delete method
	 *
	 * @param string|null $id Activity id.
	 * @return \Cake\Network\Response|null Redirects to index.
	 * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
	 */
	public function delete($id = null)
	{
		$this->request->allowMethod(['post', 'delete']);
		$activity = $this->Activities->get($id);
		if ($this->Activities->delete($activity)) {
			$this->Flash->success(__('The activity has been deleted.'));
		} else {
			$this->Flash->error(__('The activity could not be deleted. Please, try again.'));
		}
		
		return $this->redirect(['action' => 'index']);
	}
}
