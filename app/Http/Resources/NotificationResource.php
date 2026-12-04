<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $userTimezone = $request->user()->timezone ?? config('app.timezone');
            $notifications_types = ["App\\Notifications\\NewDiscussionMessage"];
            if(date('Y-m-d') <= date('2025-05-20'))
            {
                    array_push($notifications_types, "Filament\\Notifications\\DatabaseNotification");
            }
            if(\in_array($this->type, $notifications_types)){
            
                $this->type = "DatabaseNotification";   
                $this->data = [
                    'url'=>array_key_exists('url', $this->data) ? $this->data['url'] : null,
                    'title'=>array_key_exists('title', $this->data) ? trans($this->translatableNotification('title')) : null,
                    'body'=>array_key_exists('body', $this->data) ? trans($this->translatableNotification('body')) : null,
                ];   
                
            }
    if (date('Y-m-d') >= date('2025-05-20')) {
    // Create a working copy of the data
    $notificationData = $this->data;
    
    
     $notificationData['title'] = isset($this->data['title']) 
            ? trans($this->translatableNotification('title'))
            : '';
            
    $notificationData['body'] = isset($this->data['body']) 
            ? trans($this->translatableNotification('body')) 
            : '';
    // Only process if unique_id exists
    if (isset($this->data['unique_id'])) {
   
        $translationParams = ['id' => $this->data['unique_id']];
        
        // Safely translate title/body if they exist
        $notificationData['title'] = isset($this->data['title']) 
            ? trans($this->translatableNotification('title'), $translationParams) 
            : $this->data['title'];
            
        $notificationData['body'] = isset($this->data['body']) 
            ? trans($this->translatableNotification('body'), $translationParams) 
            : $this->data['body'];
    }

    
    // Return full notification object with processed data
    return [
        'id' => $this->id,
        'type' => $this->type,
        'data' => $notificationData, // Use the modified copy
        'read_at' => $this->read_at,
        'created_at' => $this->created_at->setTimezone($userTimezone)->toDateTimeString(),
        'updated_at' => $this->updated_at->setTimezone($userTimezone)->toDateTimeString(),
        'timezone' => $userTimezone, 
    ];
    }
     
    // Default return (before May 20, 2025)
    return [
        'id' => $this->id,
        'type' => $this->type,
        'data' => $this->data, // Original unmodified data
        'read_at' => $this->read_at,
        'created_at' => $this->created_at->setTimezone($userTimezone)->toDateTimeString(),
        'updated_at' => $this->updated_at->setTimezone($userTimezone)->toDateTimeString(),
        'timezone' => $userTimezone, 
    ];
    }
    public function translatableNotification($key){
       
        switch (trim($this->data[$key],' ')) {
            case 'Quotation Has been created':
                 return "dash.quotation_has_been_created";
            case 'Quotation Has been updated':
                 return "dash.quotation_has_been_created";
            case 'Quota has been rejected by client':
                    return "dash.quota_has_been_rejected";
            case 'You can now process from the top of the quotation details page':
                    return "dash.quota_action_to_take";
         
            case 'Order Has been created':
                 return "dash.order_has_been_created";
            case 'Order Has been Approved By Client':
                 return "dash.order_has_been_approved";
            case 'Order has been rejected by client':
                 return "dash.order_has_been_approved";
            case 'You can now Approve / Reject the order from the top of the order details page':
                 return "dash.order_action_to_take";

            case 'You can now process from the top of the payment details page':
                 return "dash.payment_action_to_take";
            case 'Complaint Has been updated':
                 return "dash.complaint_has_been_updated";
           
                break;
            
            default:
                 return $this->data[$key];
                break;
        }
    }
}