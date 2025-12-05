export class DynamicModal {
    configure(entityId, actionBase, form = "#delete-form") {
       const actionForm = form != null ? form : "#delete-form";
        const deleteForm = document.querySelector(actionForm);
        if (deleteForm) {
            deleteForm.action = `${actionBase}/${entityId}`;
            console.log("Form action set to:", deleteForm.action); 
        }    
    }   
}    