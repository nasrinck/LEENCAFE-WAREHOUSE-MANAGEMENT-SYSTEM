self.addEventListener('push', function (event) {
    let data = {};

    if (event.data) {
        try {
            data = event.data.json();
        } catch (error) {
            data = {
                title: 'CAFE LEEN Stock Alert',
                body: event.data.text()
            };
        }
    }

    const title = data.title || 'CAFE LEEN Stock Alert';

    const options = {
        body: data.message || data.body || 'You have a new stock alert.',
        icon: '/favicon.ico',
        badge: '/favicon.ico',
        data: {
            url: data.url || '/dashboard'
        }
    };

    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    const targetUrl = event.notification.data.url || '/dashboard';

    event.waitUntil(
        clients.matchAll({
            type: 'window',
            includeUncontrolled: true
        }).then(function (windowClients) {
            for (const client of windowClients) {
                if ('focus' in client) {
                    return client.navigate(targetUrl).then(function () {
                        return client.focus();
                    });
                }
            }

            return clients.openWindow(targetUrl);
        })
    );
});