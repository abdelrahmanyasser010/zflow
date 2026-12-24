<?php

return [
    'ai' => [
        'title' => 'AI-Powered Business Automation for Companies',
        'description' => 'Automate business workflows with AI, from drafting answers and processing documents to connecting CRM and ERP systems, while keeping people in control of important decisions.',
        'items' => [
            ['AI agents and assistants', 'Help employees look up an order, gather context and start an approved workflow within their permissions.'],
            ['Workflow automation', 'Route requests to the right approver, send reminders and synchronize records between systems.'],
            ['Conversational AI', 'Answer routine questions or collect a new lead’s requirements. Pass complex cases to a person with the conversation history.'],
            ['Knowledge retrieval (RAG)', 'Retrieve relevant passages from permitted documents before drafting an answer. Show the source so the reader can check it.'],
            ['Document processing', 'Sort invoices and forms, extract key fields and flag missing or uncertain values for review.'],
            ['AI integration', 'Connect a specific task to Zoho, CRM, ERP or a custom application. Define exactly which records the assistant may read or update.'],
        ],
        'example' => 'A supplier sends an invoice. The assistant extracts the order number and compares the amount with purchasing records. Finance reviews discrepancies and decides whether to post the invoice.',
        'steps' => ['Choose a task and define the data people may share. Agree on access, privacy and retention rules.', 'Test a pilot against reviewed examples, missing information and conflicting documents. Check sources and require approval for sensitive actions.', 'Monitor errors and overrides, review permissions and give staff a manual fallback when the output is unreliable.'],
    ],
    'mobile' => [
        'title' => 'Android & iOS Mobile App Development Company',
        'description' => 'ZFlow Solutions builds Android and iOS mobile apps for customers and field teams, with user experience design, backend integration and support after launch.',
        'items' => [
            ['Android and iOS', 'Compare native and cross-platform delivery against device features, operating systems and maintenance needs.'],
            ['Mobile UI and UX', 'Prototype the shortest useful path through each task. Test touch targets, Arabic layouts and English navigation.'],
            ['Business and field apps', 'Give teams the assignments and customer information they need to update work at the point of service.'],
            ['Commerce and marketplaces', 'Plan product discovery, baskets and orders, or let customers compare providers and request bookings.'],
            ['Logistics and mobility', 'Design separate flows for riders, drivers and coordinators to see routes and follow trip or shipment status.'],
            ['Backend and API integration', 'Connect the app to existing services, define access by role and handle interrupted requests without duplicating orders.'],
        ],
        'example' => 'A customer requests a repair. A coordinator assigns a visit, the technician records the outcome and the customer sees the updated status in the app.',
        'steps' => ['Map customer and staff journeys, device requirements and the information each person can access.', 'Test a prototype with users, then connect APIs and verify key tasks on agreed devices and network conditions.', 'Plan release, application maintenance and support. Agree on how to handle device updates, reported issues and new features.'],
    ],
];
