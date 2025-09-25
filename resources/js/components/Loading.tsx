import React from 'react';

interface LoadingProps {
    message?: string;
}

const Loading: React.FC<LoadingProps> = ({ message = "Chargement..." }) => {
    return (
        <div className="fixed inset-0 bg-gradient-to-b from-gray-50 to-white z-50 flex items-center justify-center">
            <div className="text-center">
                {/* Logo/Icon Animation */}
                <div className="mb-8">
                    <div className="relative mx-auto w-20 h-20">
                        {/* Animated circles */}
                        <div className="absolute inset-0 rounded-full border-4 border-gray-200"></div>
                        <div className="absolute inset-0 rounded-full border-4 border-lime-400 border-t-transparent animate-spin"></div>
                        
                        {/* Center icon */}
                        <div className="absolute inset-0 flex items-center justify-center">
                            <div className="w-8 h-8 bg-lime-400 rounded-lg flex items-center justify-center">
                                <svg className="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Loading text */}
                <div className="space-y-2">
                    <h2 className="text-2xl font-jakarta-bold text-gray-900">
                        IYBA SEED
                    </h2>
                    <p className="text-gray-600 font-medium">
                        {message}
                    </p>
                </div>

                {/* Progress dots */}
                <div className="flex justify-center space-x-2 mt-8">
                    <div className="w-2 h-2 bg-lime-400 rounded-full animate-pulse"></div>
                    <div className="w-2 h-2 bg-lime-400 rounded-full animate-pulse" style={{ animationDelay: '0.2s' }}></div>
                    <div className="w-2 h-2 bg-lime-400 rounded-full animate-pulse" style={{ animationDelay: '0.4s' }}></div>
                </div>

                {/* Loading bar */}
                <div className="mt-6 w-64 mx-auto">
                    <div className="h-1 bg-gray-200 rounded-full overflow-hidden">
                        <div className="h-full bg-gradient-to-r from-lime-400 to-lime-500 rounded-full animate-pulse"></div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Loading;
