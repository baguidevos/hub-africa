export default function Partners() {
    const partners = [
        {
            id: 1,
            name: "IYBA SEED",
            logo: "/images/iyba-seed.png", // Placeholder, replace with actual path
            description: "Initiative for Youth Business and Agriculture SEED"
        },
     
    ];

    return (
        <section className="bg-office-red-2 py-16 px-6 lg:px-16">
            <div className="max-w-7xl mx-auto">
                <div className="flex flex-col lg:flex-row items-center justify-center space-y-8 lg:space-y-0 lg:space-x-8">
                    {partners.map((partner) => (
                        <div key={partner.id} className="flex flex-col items-center text-center">
                            {/* Logo */}
                                <img 
                                    src={partner.logo} 
                                    alt={`${partner.name} logo`} 
                                    className="w-48 object-contain"
                                />
                            
                            {/* Partner Name */}
                         
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}

