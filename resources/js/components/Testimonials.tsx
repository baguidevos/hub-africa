import { useState, useRef, useEffect } from 'react';
import { ChevronLeft, ChevronRight, Star } from 'lucide-react';

interface Testimonial {
    id: number;
    name: string;
    role: string;
    company: string;
    date: string;
    rating: number;
    title: string;
    text: string;
    avatar: string;
}

export default function Testimonials() {
    const testimonials: Testimonial[] = [
        {
            id: 1,
            name: "Louis Vast",
            role: "Co-fondateur",
            company: "Homie",
            date: "28/11/2025",
            rating: 5,
            title: "Très bonne plateforme",
            text: "L'offre est claire, nous avons pu trouver un CTO dans un temps imparti très serré.",
            avatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&q=80"
        },
        {
            id: 2,
            name: "Simbara Hissirou",
            role: "Co-fondateur",
            company: "Ad'Coin",
            date: "23/11/2025",
            rating: 5,
            title: "Extrêmement satisfait de la plateforme",
            text: "Extrêmement satisfait de la plateforme. J'ai trouvé mon CTO en quelques semaines. Merci à l'équipe spécialement.",
            avatar: "https://images.unsplash.com/photo-1531384441138-2736e62e0919?auto=format&fit=crop&w=100&q=80"
        },
        {
            id: 3,
            name: "Talia Lipiec",
            role: "Co-fondateur",
            company: "FizYou",
            date: "19/11/2025",
            rating: 5,
            title: "Super site pour une super rencontre",
            text: "Super site pour une super rencontre et association. Je recommande!",
            avatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80"
        },
        {
            id: 4,
            name: "Marc Dupont",
            role: "CEO",
            company: "TechStart",
            date: "15/11/2025",
            rating: 5,
            title: "Une expérience incroyable",
            text: "Grâce à cette plateforme, j'ai pu lancer mon projet en un temps record. Le réseau est très qualitatif.",
            avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=100&q=80"
        }
    ];

    const [currentIndex, setCurrentIndex] = useState(0);
    const [visibleCards, setVisibleCards] = useState(3);
    const containerRef = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const handleResize = () => {
            if (window.innerWidth < 768) setVisibleCards(1);
            else if (window.innerWidth < 1024) setVisibleCards(2);
            else setVisibleCards(3);
        };
        handleResize();
        window.addEventListener('resize', handleResize);
        return () => window.removeEventListener('resize', handleResize);
    }, []);

    const maxIndex = Math.max(0, testimonials.length - visibleCards);

    const handlePrev = () => {
        setCurrentIndex(prev => Math.max(0, prev - 1));
    };

    const handleNext = () => {
        setCurrentIndex(prev => Math.min(maxIndex, prev + 1));
    };

    return (
        <section className="py-24 px-6 lg:px-16 bg-gray-50">
            <div className="max-w-7xl mx-auto">
                {/* Header */}
                <div className="text-center mb-16">
                    <h2 className="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
                        Ils ont trouvé leur associé sur <span className="text-brand-secondary">Hub-Africa</span>
                    </h2>
                </div>

                {/* Carousel Container */}
                <div className="relative flex items-center">
                    {/* Prev Button */}
                    <button
                        onClick={handlePrev}
                        disabled={currentIndex === 0}
                        className={`absolute left-0 -ml-4 lg:-ml-12 z-10 p-2 rounded-full bg-white shadow-md border border-gray-100 transition-opacity ${currentIndex === 0 ? 'opacity-0 cursor-default' : 'opacity-100 hover:bg-gray-50'
                            }`}
                        aria-label="Précédent"
                    >
                        <ChevronLeft className="w-6 h-6 text-gray-600" />
                    </button>

                    {/* Cards Window */}
                    <div className="w-full overflow-hidden" ref={containerRef}>
                        <div
                            className="flex transition-transform duration-500 ease-out"
                            style={{
                                transform: `translateX(-${currentIndex * (100 / visibleCards)}%)`,
                            }}
                        >
                            {testimonials.map((testimonial) => (
                                <div
                                    key={testimonial.id}
                                    className="flex-shrink-0 px-4"
                                    style={{ width: `${100 / visibleCards}%` }}
                                >
                                    <div className="bg-white rounded-xl p-8 shadow-sm border border-gray-100 h-full flex flex-col">
                                        {/* Top Row: Stars & Date */}
                                        <div className="flex justify-between items-start mb-4">
                                            <div className="flex space-x-1">
                                                {[...Array(5)].map((_, i) => (
                                                    <Star
                                                        key={i}
                                                        className={`w-5 h-5 ${i < testimonial.rating ? 'fill-[#FF5A5F] text-[#FF5A5F]' : 'text-gray-300'
                                                            }`}
                                                    />
                                                ))}
                                            </div>
                                            <span className="text-sm text-gray-400 font-medium">
                                                {testimonial.date}
                                            </span>
                                        </div>

                                        {/* Title */}
                                        <h3 className="text-lg font-bold text-gray-900 mb-3">
                                            {testimonial.title}
                                        </h3>

                                        {/* Text */}
                                        <p className="text-gray-600 text-sm leading-relaxed mb-8 flex-grow">
                                            {testimonial.text}
                                        </p>

                                        {/* User Profile */}
                                        <div className="flex items-center mt-auto">
                                            <img
                                                src={testimonial.avatar}
                                                alt={testimonial.name}
                                                className="w-12 h-12 rounded-full object-cover mr-4 bg-gray-200"
                                            />
                                            <div>
                                                <div className="font-semibold text-gray-900 text-sm">
                                                    {testimonial.name}
                                                </div>
                                                <div className="text-gray-500 text-xs">
                                                    {testimonial.role} de {testimonial.company}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Next Button */}
                    <button
                        onClick={handleNext}
                        disabled={currentIndex >= maxIndex}
                        className={`absolute right-0 -mr-4 lg:-mr-12 z-10 p-2 rounded-full bg-white shadow-md border border-gray-100 transition-opacity ${currentIndex >= maxIndex ? 'opacity-0 cursor-default' : 'opacity-100 hover:bg-gray-50'
                            }`}
                        aria-label="Suivant"
                    >
                        <ChevronRight className="w-6 h-6 text-gray-600" />
                    </button>
                </div>
            </div>
        </section>
    );
}