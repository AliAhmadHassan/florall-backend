<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Shares Controller
 *
 * @property \App\Model\Table\SharesTable $Shares
 */
class SharesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Pages', 'EventTypes', 'SubCategories']
        ];
        $shares = $this->paginate($this->Shares);

        $this->set(compact('shares'));
        $this->set('_serialize', ['shares']);
    }

    /**
     * View method
     *
     * @param string|null $id Share id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $share = $this->Shares->get($id, [
            'contain' => ['Pages', 'EventTypes', 'SubCategories', 'Publicities', 'Flowers', 'LikesShares', 'SharesCities']
        ]);

        $this->set('share', $share);
        $this->set('_serialize', ['share']);
    }

    public function getBySubCategoryId2($id = null)
    {
    	$shareItem= $this->Shares->get($id);
    	
    	$sharesBySubCategory = array();
    	
    	
    		$shareTemp = array();
    		
    		$shareTemp["id"] = $shareItem->id;
    		$shareTemp["page_id"] = $shareItem->page_id;
    		$shareTemp["eventType_id"] = $shareItem->eventType_id;
    		$shareTemp["subCategory_id"] = $shareItem->subCategory_id;
    		$shareTemp["description"] = $shareItem->description;
    		$shareTemp["address"] = $shareItem->address;
    		$shareTemp["event_name"] = $shareItem->event_name;
    		$shareTemp["activity_area"] = $shareItem->activity_area;
    		$shareTemp["ispend_fromd"] = $shareItem->spend_from;
    		$shareTemp["spend_to"] = $shareItem->spend_to;
    		$shareTemp["donate"] = $shareItem->donate;
    		$shareTemp["lend"] = $shareItem->lend;
    		$shareTemp["created"] = $shareItem->created;
    		$shareTemp["modified"] = $shareItem->modified;
    		$shareTemp["active"] = $shareItem->active;
    		$shareTemp["dt_s"] = $shareItem->dt_s;
    		
    		$page = (new PagesController())->getByPageId($shareItem->page_id);
    		$shareTemp["name"] = $page->name;
    		$shareTemp["perfilPath"] = $page->photo_patch;
    		
    		$shareTemp["sharesPhotos"] = (new SharesPhotosController())->getByShareId($shareItem->id);
    		$shareTemp["flowers"] = (new FlowersController())->getByShareId($shareItem->id);
    		$sharesCities = (new SharesCitiesController())->getByShareId($shareItem->id);
    		
    		$cities = array();
    		foreach ($sharesCities as $sharesCitiesItem){
    			$cities[] = (new CitiesController())->View($sharesCitiesItem->city_id);
    			
    		}
    		$shareTemp["cities"] = $cities;
    		
    		
    		
    		
    		foreach ($shareTemp["flowers"] as $flowersItem){
    			$shareTemp["colors"]= (new ColorsController())->getByflowerId($flowersItem->id);
    			
    		}
    		
    		
    		
    		$sharesBySubCategory[] = $shareTemp;
    	
    	
    	
    	$this->set(compact('sharesBySubCategory'));
    	$this->set('_serialize', ['sharesBySubCategory']);
    }
    
    public function getBySubCategoryId($id = null)
    {
    	$sharesAux= $this->Shares->find('all', array('conditions' => ['subCategory_id' => $id]));
    	
    	$sharesBySubCategory = array();
    	
    	foreach ($sharesAux as $shareItem){
    		$shareTemp = array();
    		
    		$shareTemp["id"] = $shareItem->id;
    		$shareTemp["page_id"] = $shareItem->page_id;
    		$shareTemp["eventType_id"] = $shareItem->eventType_id;
    		$shareTemp["subCategory_id"] = $shareItem->subCategory_id;
    		$shareTemp["description"] = $shareItem->description;
    		$shareTemp["address"] = $shareItem->address;
    		$shareTemp["event_name"] = $shareItem->event_name;
    		$shareTemp["activity_area"] = $shareItem->activity_area;
    		$shareTemp["ispend_fromd"] = $shareItem->spend_from;
    		$shareTemp["spend_to"] = $shareItem->spend_to;
    		$shareTemp["donate"] = $shareItem->donate;
    		$shareTemp["lend"] = $shareItem->lend;
    		$shareTemp["created"] = $shareItem->created;
    		$shareTemp["modified"] = $shareItem->modified;
    		$shareTemp["active"] = $shareItem->active;
    		$shareTemp["dt_s"] = $shareItem->dt_s;
    		
    		$page = (new PagesController())->getByPageId($shareItem->page_id);
    		$shareTemp["name"] = $page->name;
    		$shareTemp["perfilPath"] = $page->photo_patch;
    		
    		$shareTemp["sharesPhotos"] = (new SharesPhotosController())->getByShareId($shareItem->id);
    		$shareTemp["flowers"] = (new FlowersController())->getByShareId($shareItem->id);
    		$sharesCities = (new SharesCitiesController())->getByShareId($shareItem->id);
    		
    		$cities = array();
    		foreach ($sharesCities as $sharesCitiesItem){
    			$cities[] = (new CitiesController())->View($sharesCitiesItem->city_id);
    			
    		}
    		$shareTemp["cities"] = $cities;
    		
    		
    		
    		
    		foreach ($shareTemp["flowers"] as $flowersItem){
    			$shareTemp["colors"]= (new ColorsController())->getByflowerId($flowersItem->id);
    			
    		}
    		
    		
    		
    		$sharesBySubCategory[] = $shareTemp;
    	}
    	
    	
    	$this->set(compact('sharesBySubCategory'));
    	$this->set('_serialize', ['sharesBySubCategory']);
    }
    
    public function getByDescription($id = null){
    	$share = $this->Shares->find('all', array(
    			'conditions' => ['description like' => '%'.$id.'%']	
    	));
    	
    	return $share;
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $share = $this->Shares->newEntity();
        if ($this->request->is('post')) {
            $share = $this->Shares->patchEntity($share, $this->request->getData());
            if ($this->Shares->save($share)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $share->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The share has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The share could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Shares->Pages->find('list', ['limit' => 200]);
        $eventTypes = $this->Shares->EventTypes->find('list', ['limit' => 200]);
        $subCategories = $this->Shares->SubCategories->find('list', ['limit' => 200]);
        $publicities = $this->Shares->Publicities->find('list', ['limit' => 200]);
        $this->set(compact('share', 'pages', 'eventTypes', 'subCategories', 'publicities'));
        $this->set('_serialize', ['share']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Share id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $share = $this->Shares->get($id, [
            'contain' => ['Publicities']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $share = $this->Shares->patchEntity($share, $this->request->getData());
            if ($this->Shares->save($share)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $share->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The share has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The share could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Shares->Pages->find('list', ['limit' => 200]);
        $eventTypes = $this->Shares->EventTypes->find('list', ['limit' => 200]);
        $subCategories = $this->Shares->SubCategories->find('list', ['limit' => 200]);
        $publicities = $this->Shares->Publicities->find('list', ['limit' => 200]);
        $this->set(compact('share', 'pages', 'eventTypes', 'subCategories', 'publicities'));
        $this->set('_serialize', ['share']);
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
    			$HttpJsonResult['msg'] = 'The share has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The share could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    public function disable($id = null)
    {
    	$HttpJsonResult= array();
    	$share = $this->Shares->get($id, [
    			'contain' => []
    	]);
    	
    	$share->active = false;
    	if ($this->Users->save($share)) {
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'The share has been saved.';
    		$HttpJsonResult['pk'] = $id;
    	}
    	else
    	{
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'The share could not be saved. Please, try again.';
    		$HttpJsonResult['pk'] = 0;
    	}
    	
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    /**
     * Delete method
     *
     * @param string|null $id Share id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $share = $this->Shares->get($id);
        if ($this->Shares->delete($share)) {
            $this->Flash->success(__('The share has been deleted.'));
        } else {
            $this->Flash->error(__('The share could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
