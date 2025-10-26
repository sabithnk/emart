// Run this in browser console on Store Panel to disable subscription
// Open browser console (F12) and paste this code

// Disable subscription model in Firebase
database.collection('settings').doc('vendor').set({
    subscription_model: false,
    commission_model: false
}, {merge: true}).then(() => {
    console.log('Vendor settings updated');
    
    // Also update global settings
    database.collection('settings').doc('globalSettings').set({
        subscription_model: false,
        commission_model: false
    }, {merge: true}).then(() => {
        console.log('Global settings updated');
        console.log('Subscription model disabled. Please refresh the page.');
    });
});

// Alternative: Update current user to have subscription
database.collection('users').where('email', '==', 'your-email@example.com').get().then((snapshot) => {
    if (snapshot.docs.length > 0) {
        const userDoc = snapshot.docs[0];
        userDoc.ref.update({
            subscriptionPlanId: 'free',
            isSubscribed: true,
            section_id: 'your-section-id'
        }).then(() => {
            console.log('User subscription updated');
        });
    }
}); 