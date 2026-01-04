<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\ORM\TableRegistry;

/**
 * CommentsFeeds Controller
 *
 * @property \App\Model\Table\CommentsFeedsTable $CommentsFeeds
 */
class CommentsFeedsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Pages', 'Feeds']
        ];
        $commentsFeeds = $this->paginate($this->CommentsFeeds);

        $this->set(compact('commentsFeeds'));
        $this->set('_serialize', ['commentsFeeds']);
    }

    /**
     * View method
     *
     * @param string|null $id Comments Feed id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $commentsFeed = $this->CommentsFeeds->get($id, [
            'contain' => ['Pages', 'Feeds']
        ]);

        $this->set('commentsFeed', $commentsFeed);
        $this->set('_serialize', ['commentsFeed']);
    }

    public function returnById($id = null)
    {
        $commentsFeed = $this->CommentsFeeds->get($id);
        
        return $commentsFeed;
    }
    
    public function getByPageId($id = null)
    {
    	$commentsFeeds= $this->CommentsFeeds->find('all', array(
    			'conditions' => ['page_id' => $id],
    			'order' => 'id'
    	));
    	
    	$this->set(compact('commentsFeeds'));
    	$this->set('_serialize', ['commentsFeeds']);
    }
    
    public function getByfeedId($id = null)
    {
    	$commentsFeedsTemp= $this->CommentsFeeds->find('all', array(
    			'conditions' => ['feed_id' => $id],
    			'order' => 'id'
    	));
    	
    	$commentsFeeds = array();
    	foreach ($commentsFeedsTemp as $CommentsAux){
    		$CommentsFeedsItem = array();
    		$CommentsFeedsItem["id"] = $CommentsAux->id;
    		$CommentsFeedsItem["page_id"] = $CommentsAux->page_id;
    		$CommentsFeedsItem["feed_id"] = $CommentsAux->feed_id;
    		$CommentsFeedsItem["description"] = $CommentsAux->description;
    		$CommentsFeedsItem["created"] = $CommentsAux->created;
    		$CommentsFeedsItem["modified"] = $CommentsAux->modified;
    		
    		$page = (new PagesController())->getByPageId_Entity($CommentsAux->page_id);
    		$user = (new UsersController())->getById_Entity($page->user_id);
    		
    		$CommentsFeedsItem["name"] = $page->name;
    		$CommentsFeedsItem["perfilPath"] = $page->photo_patch;
    		
    		$commentsFeeds[] = $CommentsFeedsItem;
    	}

    		$this->set(compact('commentsFeeds'));
    		$this->set('_serialize', ['commentsFeeds']);

    }
    
    public function getByCountFeedId($id = null)
    {
        $assignment = TableRegistry::get('CommentsFeeds');
        $query = $assignment->find();
        $query->select(['count' => $query->func()->count('id')]);
        $query->where(['CommentsFeeds.feed_id'=>$id]);
        $assignment = $query->toArray();
        $assignment_count = $assignment[0]->count;
        return  $assignment_count;
        
    }
    
    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $commentsFeed = $this->CommentsFeeds->newEntity();
        if ($this->request->is('post')) {
            $commentsFeed = $this->CommentsFeeds->patchEntity($commentsFeed, $this->request->getData());
            if ($this->CommentsFeeds->save($commentsFeed)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $commentsFeed->id;
            		
            		
            		(new FeedsController())->updateComments($commentsFeed->id, $commentsFeed->id);
            		return;
            	}
            	else{
                	$this->Flash->success(__('The comments feed has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The comments feed could not be saved. Please, try again.'));
            }
        }
        $pages = $this->CommentsFeeds->Pages->find('list', ['limit' => 200]);
        $feeds = $this->CommentsFeeds->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('commentsFeed', 'pages', 'feeds'));
        $this->set('_serialize', ['commentsFeed']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Comments Feed id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $commentsFeed = $this->CommentsFeeds->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $commentsFeed = $this->CommentsFeeds->patchEntity($commentsFeed, $this->request->getData());
            if ($this->CommentsFeeds->save($commentsFeed)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $commentsFeed->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The comments feed has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The comments feed could not be saved. Please, try again.'));
            }
        }
        $pages = $this->CommentsFeeds->Pages->find('list', ['limit' => 200]);
        $feeds = $this->CommentsFeeds->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('commentsFeed', 'pages', 'feeds'));
        $this->set('_serialize', ['commentsFeed']);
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
    			$HttpJsonResult['msg'] = 'The comments feed has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The comments feed could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    public function disable($id){
    	$HttpJsonResult= array();
    	$commentsFeed= $this->CommentsFeeds->get($id, [
    			'contain' => []
    	]);
    	
    	$commentsFeed->active = false;
    	if ($this->CommentsFeeds->save($commentsFeed)) {
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'The comments feed has been saved.';
    		$HttpJsonResult['pk'] = $id;
    	}
    	else
    	{
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'The comments feed could not be saved. Please, try again.';
    		$HttpJsonResult['pk'] = 0;
    	}
    	
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    /**
     * Delete method
     *
     * @param string|null $id Comments Feed id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $commentsFeed = $this->CommentsFeeds->get($id);
        if ($this->CommentsFeeds->delete($commentsFeed)) {
            $this->Flash->success(__('The comments feed has been deleted.'));
        } else {
            $this->Flash->error(__('The comments feed could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
